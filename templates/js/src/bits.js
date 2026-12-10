/**
 * Tarsus for ILIAS - The knowledge blocks of a piece of material, in the panel sliding in from
 * the right of the teacher's material list.
 *
 * @author  Tarsus GmbH
 * @license GPL-3.0-or-later
 */

import { el } from './helpers.js';
import { trapTab } from './a11y.js';

// ------------------------------------------------------------------
// Knowledge blocks of a piece of material
// ------------------------------------------------------------------

/**
 * The name of a piece of material as its row shows it, without the file
 * name below it.
 */
function materialName(row) {
  const cell = row.querySelector('td');
  if (!cell) {
    return '';
  }
  const copy = cell.cloneNode(true);
  copy.querySelectorAll('.tarsus-muted').forEach((node) => {
    node.remove();
  });
  return copy.textContent.trim();
}

/** Whether a value from the server is a block the panel can show. */
function isBlock(bit) {
  return Boolean(bit) && typeof bit.id === 'string' && bit.id !== '';
}

/** The selector of one button of one block. */
function selectorOf(bitid, action) {
  return `[data-bit="${window.CSS.escape(bitid)}"] [data-bits="${action}"]`;
}

/**
 * The selector that finds a field or a button again after the panel was
 * drawn anew.
 */
function focusKey(node) {
  if (!(node instanceof window.Element)) {
    return '';
  }
  const attribute = node.hasAttribute('data-field') ? 'data-field' : 'data-bits';
  const value = node.getAttribute(attribute);
  if (!value) {
    return '';
  }
  const item = node.closest('[data-bit]');
  const scope = item ? `[data-bit="${window.CSS.escape(item.getAttribute('data-bit'))}"] ` : '';
  return `${scope}[${attribute}="${value}"]`;
}

/**
 * The blocks the brain made of one piece of material, to read, change or
 * delete. Indexing the material again replaces them, which the panel
 * says.
 */
export default class BitsPanel {
  /**
   * @param {Object} list The material list (its texts, configuration and calls).
   * @param {Function} updateRow Shows a row's new state.
   */
  constructor(list, updateRow) {
    this.list = list;
    this.updateRow = updateRow;
    this.drawer = list.root.querySelector('[data-region="tarsus-drawer"]');
    this.panel = this.drawer.querySelector('.tarsus-drawer__panel');
    this.title = this.drawer.querySelector('[data-region="drawer-title"]');
    this.subtitle = this.drawer.querySelector('[data-region="drawer-subtitle"]');
    this.body = this.drawer.querySelector('[data-region="drawer-body"]');
    this.announcer = this.drawer.querySelector('[data-region="drawer-announcer"]');
    this.uid = `${list.root.id || 'tarsus-materials'}-bit`;
    this.generation = 0;
    this.reset();
    this.bind();
  }

  t(key, params) {
    return this.list.t(key, params);
  }

  reset() {
    // Answers to requests of an earlier opening are dropped.
    this.generation += 1;
    this.row = null;
    this.trigger = null;
    this.resourceid = '';
    this.name = '';
    this.typelabel = '';
    this.bits = [];
    this.offset = '';
    this.changed = false;
    this.loading = false;
    this.loadingMore = false;
    this.failure = '';
    this.notice = null;
    this.editing = '';
    this.draft = null;
    this.confirming = '';
    this.busy = '';
    this.expanded = {};
  }

  isOpen() {
    return !this.drawer.hidden;
  }

  icon(name) {
    const path = (this.list.config.icons || {})[name] || '';
    if (!path) {
      return '';
    }
    return `<svg class="tarsus-icon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">${path}</svg>`;
  }

  bind() {
    this.drawer.addEventListener('click', (event) => {
      const target = event.target instanceof window.Element ? event.target.closest('[data-bits]') : null;
      if (!target || target.disabled) {
        return;
      }
      const item = target.closest('[data-bit]');
      this.act(target.getAttribute('data-bits'), item ? item.getAttribute('data-bit') : '');
    });
    this.drawer.addEventListener('submit', (event) => {
      event.preventDefault();
      this.save();
    });
    this.drawer.addEventListener('input', (event) => {
      const field = event.target instanceof window.Element ? event.target.getAttribute('data-field') : '';
      if (!field || !this.draft) {
        return;
      }
      this.draft[field] = event.target.value;
      if (field === 'text' && this.draft.invalid && event.target.value.trim() !== '') {
        this.draft.invalid = false;
        this.draft.error = '';
        event.target.removeAttribute('aria-invalid');
        event.target.removeAttribute('aria-describedby');
        const error = this.drawer.querySelector('.tarsus-bit__error');
        if (error) {
          error.remove();
        }
      }
    });
    // The panel is a dialog: Tab and Shift+Tab stay inside it.
    this.drawer.addEventListener('keydown', (event) => {
      trapTab(this.panel, event);
    });
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && this.isOpen()) {
        event.preventDefault();
        this.escape();
      }
    });
    window.addEventListener('resize', () => {
      if (this.isOpen()) {
        this.measure();
      }
    });
  }

  open(row, trigger) {
    this.reset();
    this.row = row;
    this.trigger = trigger;
    this.resourceid = row.getAttribute('data-resourceid') || '';
    this.name = materialName(row);
    const cells = row.querySelectorAll('td');
    this.typelabel = cells.length > 1 ? cells[1].textContent.trim() : '';
    this.drawer.hidden = false;
    document.documentElement.classList.add('tarsus-drawer-lock');
    this.load(false);
    window.requestAnimationFrame(() => {
      this.drawer.classList.add('tarsus-drawer--open');
      this.title.focus();
    });
  }

  close() {
    if (!this.isOpen()) {
      return;
    }
    const {
      drawer, body, trigger, row,
    } = this;
    this.reset();
    drawer.classList.remove('tarsus-drawer--open');
    window.setTimeout(() => {
      if (!drawer.classList.contains('tarsus-drawer--open')) {
        drawer.hidden = true;
        body.innerHTML = '';
      }
    }, 220);
    document.documentElement.classList.remove('tarsus-drawer-lock');
    if (trigger && !trigger.hidden && document.body.contains(trigger)) {
      trigger.focus();
    } else if (row && row.querySelector('a[href]')) {
      row.querySelector('a[href]').focus();
    }
  }

  escape() {
    if (this.busy) {
      return;
    }
    if (this.confirming) {
      this.act('delete-no', this.confirming);
    } else if (this.editing) {
      this.act('cancel', this.editing);
    } else {
      this.close();
    }
  }

  announce(text) {
    const { announcer } = this;
    if (!announcer) {
      return;
    }
    announcer.textContent = '';
    window.setTimeout(() => {
      announcer.textContent = text;
    }, 60);
  }

  find(bitid) {
    return this.bits.findIndex((bit) => bit.id === bitid);
  }

  focus(selector) {
    const node = selector ? this.drawer.querySelector(selector) : null;
    if (node && !node.disabled) {
      node.focus();
    } else {
      this.title.focus();
    }
  }

  isLast() {
    return this.bits.length === 1 && this.offset === '';
  }

  act(action, bitid) {
    const index = bitid ? this.find(bitid) : -1;
    if (action === 'close') {
      this.close();
    } else if (action === 'load-more') {
      this.load(true);
    } else if (action === 'more' && index !== -1) {
      this.expanded[bitid] = !this.expanded[bitid];
      this.render();
    } else if (action === 'edit' && index !== -1) {
      this.editing = bitid;
      this.confirming = '';
      this.notice = null;
      this.draft = {
        title: this.bits[index].title || '', text: this.bits[index].text || '', error: '', invalid: false,
      };
      this.render();
      this.focus('[data-field="title"]');
    } else if (action === 'cancel') {
      this.editing = '';
      this.draft = null;
      this.render();
      this.focus(selectorOf(bitid, 'edit'));
    } else if (action === 'delete' && index !== -1) {
      if (this.isLast()) {
        // The brain keeps a resource's last block.
        this.announce(this.t('bit_last'));
        return;
      }
      this.confirming = bitid;
      this.editing = '';
      this.draft = null;
      this.notice = null;
      this.render();
      this.focus('[data-bits="delete-no"]');
    } else if (action === 'delete-no') {
      const asked = this.confirming;
      this.confirming = '';
      this.render();
      this.focus(selectorOf(asked, 'delete'));
    } else if (action === 'delete-yes' && index !== -1) {
      this.remove(bitid);
    }
  }

  load(more) {
    const { generation } = this;
    const before = this.bits.length;
    const failed = (message) => {
      if (more) {
        this.notice = { type: 'error', text: message };
      } else {
        this.failure = message;
      }
      this.render();
      this.announce(message);
    };
    if (more) {
      this.loadingMore = true;
      this.notice = null;
    } else {
      this.loading = true;
      this.failure = '';
    }
    this.render();
    return this.list.call('bits', { resourceid: this.resourceid, offset: more ? this.offset : '' })
      .then((data) => {
        if (generation !== this.generation) {
          return;
        }
        this.loading = false;
        this.loadingMore = false;
        if (data.row) {
          this.updateRow(this.row, data.row);
        }
        if (!data.ok) {
          failed(data.error || this.t('unexpected_error'));
          return;
        }
        const bits = (data.bits || []).filter(isBlock);
        this.bits = more ? this.bits.concat(bits) : bits;
        this.offset = typeof data.offset === 'string' ? data.offset : '';
        this.changed = Boolean(data.changed);
        this.render();
        if (more) {
          const first = this.bits[before];
          this.focus(first ? selectorOf(first.id, 'edit') : '[data-bits="load-more"]');
        } else {
          this.announce(this.countText());
        }
      })
      .catch((error) => {
        if (generation !== this.generation) {
          return;
        }
        this.loading = false;
        this.loadingMore = false;
        failed((error && error.message) || this.t('unexpected_error'));
      });
  }

  save() {
    const bitid = this.editing;
    const { draft, generation } = this;
    if (!bitid || !draft || this.busy) {
      return;
    }
    if (draft.text.trim() === '') {
      draft.error = this.t('bit_text_required');
      draft.invalid = true;
      this.render();
      this.focus('[data-field="text"]');
      this.announce(draft.error);
      return;
    }
    const failed = (message) => {
      this.busy = '';
      draft.error = message || this.t('unexpected_error');
      draft.invalid = false;
      this.render();
      this.focus('[data-field="text"]');
      this.announce(draft.error);
    };
    this.busy = bitid;
    draft.error = '';
    this.render();
    this.list.call('editBit', {
      resourceid: this.resourceid, bitid, title: draft.title, text: draft.text,
    })
      .then((data) => {
        if (generation !== this.generation) {
          return;
        }
        if (data.row) {
          this.updateRow(this.row, data.row);
        }
        if (data.gone) {
          this.gone();
          return;
        }
        if (!data.ok || !isBlock(data.bit)) {
          failed(data.error);
          return;
        }
        const index = this.find(bitid);
        if (index !== -1) {
          // The brain files a changed block under a new id.
          this.bits[index] = data.bit;
        }
        this.busy = '';
        this.editing = '';
        this.draft = null;
        this.notice = { type: 'success', text: this.t('bit_saved') };
        this.render();
        this.focus(selectorOf(data.bit.id, 'edit'));
        this.announce(this.t('bit_saved'));
      })
      .catch((error) => {
        if (generation === this.generation) {
          failed(error && error.message);
        }
      });
  }

  remove(bitid) {
    const { generation } = this;
    const refused = (type, message) => {
      this.busy = '';
      this.confirming = '';
      this.notice = { type, text: message || this.t('unexpected_error') };
      this.render();
      this.focus(selectorOf(bitid, 'delete'));
      this.announce(this.notice.text);
    };
    this.busy = bitid;
    this.render();
    this.list.call('deleteBit', { resourceid: this.resourceid, bitid })
      .then((data) => {
        if (generation !== this.generation) {
          return;
        }
        if (data.row) {
          this.updateRow(this.row, data.row);
        }
        if (data.gone) {
          this.gone();
          return;
        }
        if (!data.ok) {
          refused(data.last ? 'warning' : 'error', data.error);
          return;
        }
        const index = this.find(bitid);
        if (index !== -1) {
          this.bits.splice(index, 1);
        }
        this.busy = '';
        this.confirming = '';
        this.notice = { type: 'success', text: this.t('bit_deleted') };
        this.render();
        const next = this.bits[Math.min(Math.max(index, 0), this.bits.length - 1)];
        this.focus(next ? selectorOf(next.id, 'edit') : '');
        this.announce(this.t('bit_deleted'));
      })
      .catch((error) => {
        if (generation === this.generation) {
          refused('error', error && error.message);
        }
      });
  }

  /**
   * The block was changed elsewhere, mostly because the material was
   * indexed again: say so and load the list anew.
   */
  gone() {
    this.busy = '';
    this.editing = '';
    this.draft = null;
    this.confirming = '';
    this.expanded = {};
    this.notice = { type: 'warning', text: this.t('bit_gone') };
    this.title.focus();
    this.announce(this.t('bit_gone'));
    this.load(false);
  }

  countText() {
    const count = this.bits.length;
    if (this.offset !== '') {
      return this.t('bits_count_more', { count });
    }
    return count === 1 ? this.t('bits_count_one') : this.t('bits_count', { count });
  }

  render() {
    const active = document.activeElement;
    const hadFocus = this.drawer.contains(active);
    const key = hadFocus ? focusKey(active) : '';
    const scroll = this.body.scrollTop;
    const parts = [this.name, this.typelabel].filter(Boolean).join(' | ');
    this.subtitle.textContent = this.loading || this.failure ? parts : `${parts} · ${this.countText()}`;

    const nodes = [];
    if (this.notice) {
      // The notice types match the drawer's classes: success, warning, error.
      nodes.push(el('p', { class: `tarsus-drawer__${this.notice.type}`, text: this.notice.text }));
    }
    if (this.loading) {
      nodes.push(el('div', { class: 'tarsus-drawer__loading' }, [
        el('span', { class: 'tarsus-spinner', 'aria-hidden': 'true' }),
        el('span', { text: this.t('loading') }),
      ]));
    } else if (this.failure) {
      nodes.push(el('p', { class: 'tarsus-drawer__error', text: this.failure }));
    } else {
      nodes.push(el('p', { class: 'tarsus-drawer__lead', text: this.t('bits_hint') }));
      nodes.push(el('p', { class: 'tarsus-drawer__warning', text: this.t(this.changed ? 'bits_changed' : 'bits_replaced') }));
      if (!this.bits.length && this.offset === '') {
        nodes.push(el('p', { class: 'tarsus-bits__empty', text: this.t('bits_empty') }));
      } else {
        nodes.push(el('ol', { class: 'tarsus-bits' }, this.bits.map((bit, index) => this.item(bit, index))));
        if (this.isLast()) {
          nodes.push(el('p', { class: 'tarsus-bits__note', id: `${this.uid}-last`, text: this.t('bit_last') }));
        }
        if (this.offset !== '') {
          nodes.push(el('div', { class: 'tarsus-bits__more' }, [
            el('button', {
              type: 'button',
              class: 'tarsus-btn tarsus-btn--sm',
              'data-bits': 'load-more',
              disabled: this.loadingMore,
              text: this.t('bits_more'),
            }),
            this.loadingMore ? el('span', { class: 'tarsus-spinner', 'aria-hidden': 'true' }) : null,
          ]));
        }
      }
    }
    this.body.innerHTML = '';
    nodes.forEach((node) => {
      this.body.appendChild(node);
    });
    this.body.scrollTop = scroll;
    this.measure();
    if (hadFocus && !this.drawer.contains(document.activeElement)) {
      this.focus(key);
    }
  }

  item(bit, index) {
    const number = index + 1;
    const last = this.isLast();
    const locked = Boolean(this.editing || this.busy || this.confirming);
    const editLabel = this.t('bit_edit', { number });
    const deleteLabel = this.t('bit_delete', { number });
    const nodes = [
      el('div', { class: 'tarsus-bit__head' }, [
        el('span', { class: 'tarsus-bit__number', text: this.t('bit_item', { number }) }),
        bit.edited ? el('span', { class: 'tarsus-badge tarsus-badge--info', text: this.t('bit_edited') }) : null,
        el('span', { class: 'tarsus-bit__tools' }, [
          el('button', {
            type: 'button',
            class: 'tarsus-bit__tool',
            'data-bits': 'edit',
            'aria-label': editLabel,
            title: editLabel,
            disabled: locked,
            html: this.icon('edit'),
          }),
          el('button', {
            type: 'button',
            class: 'tarsus-bit__tool',
            'data-bits': 'delete',
            'aria-label': deleteLabel,
            title: last ? this.t('bit_last') : deleteLabel,
            'aria-disabled': last ? 'true' : null,
            'aria-describedby': last ? `${this.uid}-last` : null,
            disabled: locked,
            html: this.icon('trash'),
          }),
        ]),
      ]),
    ];
    if (this.editing === bit.id) {
      nodes.push(this.form(bit, index));
    } else {
      if (bit.title) {
        nodes.push(el('h3', { class: 'tarsus-bit__title', text: bit.title }));
      }
      if (bit.image) {
        // The block's text describes the picture; without one, the picture is named.
        nodes.push(el('img', { class: 'tarsus-bit__image', src: bit.image, alt: bit.text ? '' : this.t('bit_image_alt') }));
      }
      if (bit.text) {
        const open = Boolean(this.expanded[bit.id]);
        const textid = `${this.uid}-text-${index}`;
        nodes.push(el('p', { class: `tarsus-bit__text${open ? '' : ' tarsus-bit__text--clamp'}`, id: textid, text: bit.text }));
        nodes.push(el('button', {
          type: 'button',
          class: 'tarsus-bit__more',
          'data-bits': 'more',
          'aria-expanded': open ? 'true' : 'false',
          'aria-controls': textid,
          text: this.t(open ? 'bit_show_less' : 'bit_show_more'),
        }));
      }
    }
    if (this.confirming === bit.id) {
      nodes.push(this.confirmation(bit, index));
    }
    return el('li', { class: `tarsus-bit${this.busy === bit.id ? ' tarsus-bit--busy' : ''}`, 'data-bit': bit.id }, nodes);
  }

  form(bit, index) {
    const { draft } = this;
    const busy = this.busy === bit.id;
    const titleid = `${this.uid}-title-${index}`;
    const textid = `${this.uid}-edit-${index}`;
    const errorid = `${this.uid}-error-${index}`;
    const title = el('input', {
      type: 'text',
      id: titleid,
      class: 'tarsus-input',
      'data-field': 'title',
      maxlength: '1000',
      autocomplete: 'off',
      disabled: busy,
    });
    title.value = draft.title;
    const text = el('textarea', {
      id: textid,
      class: 'tarsus-input tarsus-bit__textarea',
      'data-field': 'text',
      rows: '8',
      'aria-required': 'true',
      'aria-invalid': draft.invalid ? 'true' : null,
      'aria-describedby': draft.invalid ? errorid : null,
      disabled: busy,
    });
    text.value = draft.text;
    return el('form', { class: 'tarsus-bit__form', novalidate: true }, [
      el('label', { class: 'tarsus-bit__label', for: titleid, text: this.t('bit_title_label') }),
      title,
      el('label', { class: 'tarsus-bit__label', for: textid, text: this.t('bit_text_label') }),
      text,
      draft.error ? el('p', { class: 'tarsus-bit__error', id: errorid, text: draft.error }) : null,
      el('div', { class: 'tarsus-bit__row' }, [
        el('button', {
          type: 'submit', class: 'tarsus-btn tarsus-btn--primary tarsus-btn--sm', disabled: busy, text: this.t('bit_save'),
        }),
        el('button', {
          type: 'button', class: 'tarsus-btn tarsus-btn--sm', 'data-bits': 'cancel', disabled: busy, text: this.t('bit_cancel'),
        }),
        busy ? el('span', { class: 'tarsus-spinner', 'aria-hidden': 'true' }) : null,
        busy ? el('span', { text: this.t('bit_saving') }) : null,
      ]),
    ]);
  }

  confirmation(bit, index) {
    const busy = this.busy === bit.id;
    const questionid = `${this.uid}-confirm-${index}`;
    return el('div', { class: 'tarsus-bit__confirm', role: 'group', 'aria-labelledby': questionid }, [
      el('p', { id: questionid, text: this.t('bit_delete_confirm') }),
      el('div', { class: 'tarsus-bit__row' }, [
        el('button', {
          type: 'button',
          class: 'tarsus-btn tarsus-btn--sm tarsus-btn--delete',
          'data-bits': 'delete-yes',
          disabled: busy,
          text: this.t('bit_delete_yes'),
        }),
        el('button', {
          type: 'button', class: 'tarsus-btn tarsus-btn--sm', 'data-bits': 'delete-no', disabled: busy, text: this.t('bit_cancel'),
        }),
        busy ? el('span', { class: 'tarsus-spinner', 'aria-hidden': 'true' }) : null,
        busy ? el('span', { text: this.t('bit_deleting') }) : null,
      ]),
    ]);
  }

  measure() {
    // "Show more" only where the text is cut off.
    this.body.querySelectorAll('.tarsus-bit__text').forEach((text) => {
      const button = text.nextElementSibling;
      if (button && button.classList.contains('tarsus-bit__more')) {
        button.hidden = text.classList.contains('tarsus-bit__text--clamp') && text.scrollHeight <= text.clientHeight + 1;
      }
    });
  }
}
