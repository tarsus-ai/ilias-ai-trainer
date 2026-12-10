<?php

namespace TarsusIlias\Service;

use TarsusIlias\Client\ClientFactory;
use TarsusIlias\Client\ClientInterface;
use TarsusIlias\Client\ConfigurationException;
use TarsusIlias\Client\TransportException;
use TarsusIlias\Guardrail\BlockedException;
use TarsusIlias\Guardrail\Pipeline;
use TarsusIlias\Index\Inclusions;
use TarsusIlias\Index\Indexer;
use TarsusIlias\Index\Reconciler;
use TarsusIlias\Index\Repository;
use TarsusIlias\Index\Status;
use TarsusIlias\Index\StatusSync;
use TarsusIlias\Material\Resolver;
use TarsusIlias\Material\ResourceId;
use TarsusIlias\Output\Presenter;
use TarsusIlias\Support\Ilias;

/**
 * The teacher's side: per-resource index actions, the inclusion switch and
 * the page sync, all for the course a Tarsus object lives in.
 *
 * Every resource id that arrives from the browser is checked to belong to
 * this object's course and to point at material the teacher can read -
 * isolation by id on the shared brain.
 *
 * @author  Tarsus GmbH
 * @license GPL-3.0-or-later
 */
final class ManagerApi
{
    /** @var string[] */
    public const ACTIONS = ['index', 'reindex', 'remove', 'retry'];

    /** Blocks per page of the knowledge blocks panel. */
    public const BITS_PAGE = 50;

    /** The longest title of a block, in characters. */
    public const BIT_TITLE_MAX = 1000;

    /** The longest text of a block, in characters (the brain keeps at most 5000 words). */
    public const BIT_TEXT_MAX = 50000;

    private int $objid;
    private int $containerref;
    private Repository $repo;
    private Resolver $resolver;

    public function __construct(int $objid, int $containerref)
    {
        $this->objid = $objid;
        $this->containerref = $containerref;
        $this->repo = new Repository();
        $this->resolver = new Resolver();
    }

    /**
     * Whether a resource id from the browser may be acted on here.
     */
    private function allowed(string $resourceid): bool
    {
        $parts = ResourceId::parse($resourceid);
        if ($parts === null || !ResourceId::isLocal($resourceid) || $parts['containerref'] !== $this->containerref) {
            return false;
        }
        $row = $this->repo->get($resourceid);
        if ($row !== null && !Ilias::refAlive($parts['refid'])) {
            // Material that is gone may still be withdrawn.
            return true;
        }
        return $this->resolver->inScope($parts['refid'], $this->containerref)
            && Ilias::access()->checkAccess('read', '', $parts['refid']);
    }

    /**
     * @return array<string, mixed>
     */
    private function present(string $resourceid): array
    {
        $row = $this->repo->get($resourceid);
        $status = $row->status ?? Status::NOT_INDEXED;
        return Presenter::present($resourceid, $status, (int) ($row->timemodified ?? 0))
            + ['included' => in_array($resourceid, Inclusions::forObject($this->objid), true)];
    }

    /**
     * Apply one action to one resource, synchronously.
     *
     * @return array<string, mixed> {ok, error?, row}
     */
    public function action(string $resourceid, string $action): array
    {
        if (!in_array($action, self::ACTIONS, true) || !$this->allowed($resourceid)) {
            return ['ok' => false, 'error' => Ilias::txt('invalid_resource')];
        }

        $indexer = new Indexer($this->resolver, $this->repo);
        switch ($action) {
            case 'index':
                $marked = $indexer->indexResource($resourceid);
                break;
            case 'reindex':
                $marked = $indexer->reindexResource($resourceid);
                break;
            case 'remove':
                $marked = $indexer->removeResource($resourceid);
                break;
            default:
                $marked = $indexer->retryResource($resourceid);
                break;
        }
        if (!$marked) {
            return ['ok' => false, 'error' => Ilias::txt('action_failed'), 'row' => $this->present($resourceid)];
        }

        // The whole action runs in this request: allow a slow file upload
        // to finish (the client caps uploads at 300 seconds).
        if (function_exists('set_time_limit')) {
            @set_time_limit(330);
        }
        $error = '';
        try {
            $indexer->executeNow($resourceid);
        } catch (BlockedException $e) {
            $error = Ilias::txt('guardrail_blocked_' . $e->reason);
        } catch (TransportException $e) {
            Ilias::log($e->getMessage());
            $error = Ilias::txt('transport_error');
        } catch (ConfigurationException $e) {
            $error = Ilias::txt($e->lang_key);
        }

        return ['ok' => $error === '', 'error' => $error, 'row' => $this->present($resourceid)];
    }

    /**
     * Include or exclude a resource from this object's scope.
     *
     * @return array<string, mixed>
     */
    public function setIncluded(string $resourceid, bool $included): array
    {
        if (!$this->allowed($resourceid)) {
            return ['ok' => false, 'error' => Ilias::txt('invalid_resource')];
        }
        if ($included) {
            // Only content the brain holds may be put in scope.
            $row = $this->repo->get($resourceid);
            if ($row === null || $row->status !== Status::INDEXED) {
                return ['ok' => false, 'error' => Ilias::txt('include_not_indexed'), 'row' => $this->present($resourceid)];
            }
            Inclusions::include($this->objid, $resourceid);
        } else {
            Inclusions::exclude($this->objid, $resourceid);
        }
        return ['ok' => true, 'error' => '', 'row' => $this->present($resourceid)];
    }

    /**
     * Reconcile one page of the list against the brain in a single call,
     * then finish deletions that could not be delivered earlier.
     *
     * @param string[] $resourceids
     * @return array<string, mixed>
     */
    public function sync(array $resourceids): array
    {
        $resourceids = array_values(array_unique(array_map('strval', $resourceids)));
        if (count($resourceids) > ClientInterface::BATCH_LIMIT) {
            return ['ok' => false, 'error' => Ilias::txt('too_many_resources', ['max' => ClientInterface::BATCH_LIMIT])];
        }
        foreach ($resourceids as $resourceid) {
            if (!$this->allowed($resourceid)) {
                return ['ok' => false, 'error' => Ilias::txt('invalid_resource')];
            }
        }

        $error = '';
        try {
            (new StatusSync($this->repo))->refresh($resourceids);
        } catch (BlockedException $e) {
            $error = Ilias::txt('guardrail_blocked_' . $e->reason);
        } catch (TransportException $e) {
            Ilias::log($e->getMessage());
            $error = Ilias::txt('transport_error');
        } catch (ConfigurationException $e) {
            $error = Ilias::txt($e->lang_key);
        }

        // Deliveries that failed when content left the course have nowhere
        // else to be retried from; this is the moment to finish them.
        (new Reconciler($this->repo, $this->resolver))->sweep();

        $rows = [];
        foreach ($resourceids as $resourceid) {
            $rows[] = $this->present($resourceid);
        }
        return ['ok' => $error === '', 'error' => $error, 'rows' => $rows];
    }

    /**
     * One page of the blocks the brain made from a resource, for the
     * knowledge blocks panel.
     *
     * @param string $offset Where the page starts: '' for the first page.
     * @return array<string, mixed> {ok, error, bits, offset, changed}; offset '' after the last page,
     *     changed when the material changed in the course and is about to be indexed again.
     */
    public function bits(string $resourceid, string $offset): array
    {
        $refusal = $this->bitsRefusal($resourceid);
        if ($refusal !== null) {
            return $refusal;
        }
        $changed = ($this->repo->get($resourceid)->status ?? '') === Status::PENDING_REINDEX;
        return $this->guarded(function () use ($resourceid, $offset, $changed): array {
            $page = (new Pipeline())->execute(
                static fn() => ClientFactory::getClient()->listBits($resourceid, $offset, self::BITS_PAGE)
            );
            return [
                'ok' => true,
                'error' => '',
                'bits' => array_map(static fn(array $bit): array => self::block($bit), $page['bits']),
                'offset' => (string) $page['offset'],
                'changed' => $changed,
            ];
        });
    }

    /**
     * Change the title and text of one block of a resource. The brain
     * files the block anew: the reply carries it with its new id.
     *
     * @return array<string, mixed> {ok, error, bit} or, when the block is gone, {ok: false, gone: true, error}.
     */
    public function editBit(string $resourceid, string $bitid, string $title, string $text): array
    {
        $refusal = $this->bitsRefusal($resourceid);
        if ($refusal !== null) {
            return $refusal;
        }
        $title = trim($title);
        $text = trim($text);
        if ($text === '') {
            return ['ok' => false, 'error' => Ilias::txt('bit_text_required')];
        }
        if (mb_strlen($title, 'UTF-8') > self::BIT_TITLE_MAX || mb_strlen($text, 'UTF-8') > self::BIT_TEXT_MAX) {
            return ['ok' => false, 'error' => Ilias::txt('bit_too_long')];
        }
        return $this->guarded(function () use ($resourceid, $bitid, $title, $text): array {
            if (!$this->holdsBit($resourceid, $bitid)) {
                return $this->gone();
            }
            try {
                $bit = (new Pipeline())->execute(static fn() => ClientFactory::getClient()->editBit($bitid, $title, $text));
            } catch (TransportException $e) {
                if ($e->says('NO LONGER AVAILABLE')) {
                    return $this->gone();
                }
                throw $e;
            }
            return ['ok' => true, 'error' => '', 'bit' => self::block($bit)];
        });
    }

    /**
     * Delete one block of a resource. The brain keeps a resource's last
     * block: the teacher removes the resource instead.
     *
     * @return array<string, mixed> {ok, error}; when the block is gone also gone: true, for the last block last: true.
     */
    public function deleteBit(string $resourceid, string $bitid): array
    {
        $refusal = $this->bitsRefusal($resourceid);
        if ($refusal !== null) {
            return $refusal;
        }
        return $this->guarded(function () use ($resourceid, $bitid): array {
            if (!$this->holdsBit($resourceid, $bitid)) {
                return $this->gone();
            }
            try {
                $deleted = (new Pipeline())->execute(static fn() => ClientFactory::getClient()->deleteBit($bitid, $resourceid));
            } catch (TransportException $e) {
                if ($e->says('AT LEAST ONE BIT')) {
                    return ['ok' => false, 'last' => true, 'error' => Ilias::txt('bit_last')];
                }
                if ($e->says('NO LONGER AVAILABLE')) {
                    return $this->gone();
                }
                throw $e;
            }
            return $deleted ? ['ok' => true, 'error' => ''] : ['ok' => false, 'error' => Ilias::txt('action_failed')];
        });
    }

    /**
     * Why the blocks of a resource cannot be shown or changed here: the
     * resource is not this course's, or the brain does not hold it. Null
     * when they can.
     *
     * @return array<string, mixed>|null
     */
    private function bitsRefusal(string $resourceid): ?array
    {
        if (!$this->allowed($resourceid)) {
            return ['ok' => false, 'error' => Ilias::txt('invalid_resource')];
        }
        $row = $this->repo->get($resourceid);
        if (!Presenter::hasBits($row->status ?? Status::NOT_INDEXED)) {
            return ['ok' => false, 'error' => Ilias::txt('bits_not_indexed'), 'row' => $this->present($resourceid)];
        }
        return null;
    }

    /**
     * Whether the brain holds the block and it belongs to the resource.
     * A block id comes from the browser: a block of another course's
     * material is never changed from here.
     */
    private function holdsBit(string $resourceid, string $bitid): bool
    {
        if (trim($bitid) === '') {
            return false;
        }
        $found = (new Pipeline())->execute(static fn() => ClientFactory::getClient()->findBits([$bitid]));
        foreach ($found as $bit) {
            if ($bit['id'] === $bitid && $bit['sourceid'] === $resourceid) {
                return true;
            }
        }
        return false;
    }

    /**
     * The reply when a block no longer exists, for example because the
     * material was indexed again: the browser loads the list anew.
     *
     * @return array<string, mixed>
     */
    private function gone(): array
    {
        return ['ok' => false, 'gone' => true, 'error' => Ilias::txt('bit_gone')];
    }

    /**
     * Run a call to the brain for the knowledge blocks panel; a refusal
     * of the guardrails, an unreachable brain or a missing setting is
     * answered with its message.
     *
     * @param callable(): array<string, mixed> $work Returns the reply.
     * @return array<string, mixed>
     */
    private function guarded(callable $work): array
    {
        try {
            return $work();
        } catch (BlockedException $e) {
            return ['ok' => false, 'error' => Ilias::txt('guardrail_blocked_' . $e->reason)];
        } catch (TransportException $e) {
            Ilias::log($e->getMessage());
            return ['ok' => false, 'error' => Ilias::txt('transport_error')];
        } catch (ConfigurationException $e) {
            return ['ok' => false, 'error' => Ilias::txt($e->lang_key)];
        }
    }

    /**
     * A block as the browser gets it: what the panel shows, without the
     * resource it belongs to.
     *
     * @param array<string, mixed> $bit The block from the client.
     * @return array<string, mixed>
     */
    private static function block(array $bit): array
    {
        return [
            'id' => (string) ($bit['id'] ?? ''),
            'type' => (string) ($bit['type'] ?? 'text'),
            'title' => (string) ($bit['title'] ?? ''),
            'text' => (string) ($bit['text'] ?? ''),
            'image' => (string) ($bit['image'] ?? ''),
            'edited' => !empty($bit['edited']),
        ];
    }
}
