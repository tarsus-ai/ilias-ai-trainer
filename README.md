<p align="center">
  <a href="https://tarsus.ai"><img src="https://framerusercontent.com/images/bhXmm51vAp3AcBXb7St6VJakI4.webp" alt="The Tarsus AI learning coach: a course with learning goals, explanation cards, exercises and progress" width="920"></a>
</p>

<h1 align="center">Tarsus for ILIAS</h1>

<p align="center">
  <b>The Tarsus AI learning coach inside every ILIAS course.</b><br>
  Explanations, graphics, simulations, exercises and live calls – generated in the dialogue, from your own course material only.<br>
  Learners <b>build</b>, <b>test</b>, <b>talk</b> and <b>ask</b>; teachers choose the material and follow the progress.
</p>

<p align="center">
  <a href="https://github.com/tarsus-ai/ilias-ai-trainer/releases/latest"><img alt="Latest release" src="https://img.shields.io/github/v/release/tarsus-ai/ilias-ai-trainer?label=release&color=1f4e79"></a>
  <img alt="ILIAS 9, 10, 11 and 12" src="https://img.shields.io/badge/ILIAS-9%20%7C%2010%20%7C%2011%20%7C%2012-1f4e79">
  <img alt="Languages" src="https://img.shields.io/badge/UI-English%20%7C%20Deutsch-555">
  <a href="LICENSE"><img alt="Licence GPL-3.0-or-later" src="https://img.shields.io/badge/licence-GPL--3.0--or--later-2e7d32"></a>
</p>

<p align="center">
  <a href="https://tarsus.ai">Website</a> ·
  <a href="https://tarsus.ai/funktionen">Features</a> ·
  <a href="#getting-access">Get access</a> ·
  <a href="https://github.com/tarsus-ai/ilias-ai-trainer/releases">Download</a> ·
  <a href="#installation">Install</a> ·
  <a href="#watch">Videos</a> ·
  <a href="https://www.youtube.com/@tarsus-ai">YouTube</a>
</p>

---

Tarsus is an AI learning coach for training providers, companies and universities. It explains, lets learners practise, talks with them and answers their questions – always from the organisation's own documents, at the right level for each person. **Tarsus for ILIAS** brings this coach into ILIAS as a repository object (`RepositoryObject/Tarsus`, type `xtar`): a *Tarsus* object lives in a course or group like any other object, uses only the material the teacher has indexed and included, and reports back into ILIAS' learning progress. The conversations run in the Tarsus brain; the plugin shows exactly what Tarsus sends and keeps only the figures ILIAS needs.

> This repository contains **no API keys and no brain IDs**. The plugin starts in demo mode; the credentials for a real brain are entered in ILIAS' plugin configuration and stay in the ILIAS database – the API key is never sent to a browser. See [Getting access](#getting-access).

**Contents** · [What the coach does](#what-the-coach-does) · [Inside ILIAS](#inside-ilias) · [Watch](#watch) · [Getting access](#getting-access) · [Requirements](#requirements) · [Installation](#installation) · [Updating](#updating) · [If something does not work](#if-something-does-not-work) · [Configuration](#configuration) · [Packages, AI credits and the monthly limit](#packages-ai-credits-and-the-monthly-limit) · [Interaction types](#interaction-types) · [Result and progress](#result-and-progress) · [Accessibility](#accessibility-screen-readers-and-keyboard) · [Data and privacy](#data-and-privacy) · [Development](#development) · [Acknowledgements](#acknowledgements) · [Licence](#licence)

## What the coach does

### Four ways to learn

| Build knowledge | Test knowledge | Ask a question |
|:--:|:--:|:--:|
| <img src="https://framerusercontent.com/images/s0fmuHNzzQzugFWdZ64BNRzBZVE.webp" alt="Explanation card built from the course material" width="400"> | <img src="https://framerusercontent.com/images/hgagwUKE5rL19zOgU4zCXHDL8wk.webp" alt="Spreadsheet task with line-by-line feedback" width="400"> | <img src="https://framerusercontent.com/images/Gg6PdLZrXoksmnEkebq2iomzcCM.webp" alt="The coach answers a question and shows the calculation path" width="400"> |
| Explanation cards, one idea at a time, with examples for the target group and optional narration. A check question closes each unit. | Exercises with feedback that moves learners on: single choice, true/false, open questions, rule of three, spreadsheet calculations and accounting exercises – with experience points and a progress bar. | Questions in the learner's own words, typed or spoken, answered from the included material – with the sources the answer is based on. |

**Live interaction** – the fourth mode: the learner talks with the AI trainer in a voice call, and the slides for the conversation appear while it talks. Like every mode, teachers switch it on or off per object.

### Graphics, simulations and 3D models on demand

| | | |
|:--:|:--:|:--:|
| <img src="https://framerusercontent.com/images/Cosivt9X6HrNKgVnRe4uAuwSXI.webp" alt="Rotatable 3D cylinder with diameter and height" width="400"> | <img src="https://framerusercontent.com/images/uZ93hce6VN7ddmDdqNunRz8mg.webp" alt="Interactive characteristic curve: a slider moves the operating point" width="400"> | <img src="https://framerusercontent.com/images/XuhQqOxDZ7REyDl40HnvMnVjpms.webp" alt="Decision tree: what does the body orbit?" width="400"> |
| **3D models** that learners can turn and measure. | **Simulations** where a slider changes the physics and the result follows. | **Diagrams and animations** drawn for the question at hand. |

With the *AI-driven* interaction type the coach answers inside ILIAS with such pages – small HTML programs rendered in a sandboxed frame – in *Ask a question* and in *Build knowledge*. See [Interaction types](#interaction-types).

### Many task formats

| | | | |
|:--:|:--:|:--:|:--:|
| <img src="https://framerusercontent.com/images/sdtCvG7M3Q59Nl80mwa2yOOaMTY.webp" alt="Single-choice question with explanation" width="300"> | <img src="https://framerusercontent.com/images/du1FTrsuwAElUTZUEEC5v1euI.webp" alt="Open question with partial credit and feedback on what is missing" width="300"> | <img src="https://framerusercontent.com/images/uNSphTDFSP6R85PZw7wZVvGQK0.webp" alt="True-or-false task with a check button" width="300"> | <img src="https://framerusercontent.com/images/rmkJPlhI2NqsHY2Xt1UFnddNeoU.webp" alt="Calculation chain with two correctly computed values" width="300"> |
| Single choice with an explanation | Open questions with partial credit | True or false | Calculation chains, spreadsheets and accounting exercises |

### The right level for every person

The coach adapts to the **DQR level**, the **taxonomy stage** (Anderson & Krathwohl), the **learning pace**, the **target group** and the **thinking level** that the teacher sets per object. Which task comes next is decided from the learner's answers – the same ideas as in item response theory – so strong learners are stretched and nobody is left behind. With **visual accessibility** switched on, the coach describes in words what pictures and diagrams show, for learners who use a screen reader. Read more in the Tarsus [Praxiswissen](https://tarsus.ai/praxiswissen) articles and watch the explainers under [Watch](#watch).

## Inside ILIAS

<p align="center">
  <img src="docs/screenshots/v2/ai_driven_answer.png" alt="A learner asks for a visualisation and receives an interactive answer page in ILIAS" width="900">
</p>

### For learners

| Ask a question | View sources |
|:--:|:--:|
| ![An answer with View sources at the top right](docs/screenshots/v2/ask_answer.png) | ![The sources of an answer in a panel sliding in from the right](docs/screenshots/v2/sources_panel.png) |
| Typed or spoken questions, answered from the included material. *View sources* sits at the top right of every answer Tarsus based on the material. | The passages, tables and pictures Tarsus used, in a panel that slides in from the right – each with *Open in ILIAS*. |

| Build knowledge |
|:--:|
| ![A learning stack with slides, narration and Ask about this](docs/screenshots/v2/build_stack.png) |
| Learning objectives, then stacks of slides with pictures and diagrams where Tarsus puts them, narration on request and check questions. *Ask about this* at the top right of a stack or quiz question sends the next question about exactly that. |

- The modes in the order Tarsus uses: **Build knowledge**, **Test knowledge**, **Live interaction**, **Ask a question**. Widgets form a centred column like in Tarsus.
- **Spoken questions:** record, listen back, send – the answer shows the recording and the text Tarsus heard.
- **Live interaction:** a voice call with the AI trainer. The call runs sealed off from ILIAS, like the AI trainer's other pages; the microphone is recorded by the plugin and passed on to the call.
- **Screen readers and keyboard:** everything works without a mouse, and screen readers hear the answers, the results and every step – see [Accessibility](#accessibility-screen-readers-and-keyboard).
- **English and German**, following the user's interface language. A **help button** opens the support links and videos the administrator configured.

### For teachers

The buttons above the coach open panels that slide in from the right, as in Tarsus:

| Settings | Evaluation | History |
|:--:|:--:|:--:|
| ![Settings panel](docs/screenshots/v2/teacher_settings.png) | ![Evaluation panel](docs/screenshots/v2/teacher_evaluation.png) | ![History panel](docs/screenshots/v2/teacher_history.png) |
| Modes, interaction type, thinking level, didactics (conversation style, DQR level, target group, taxonomy levels, question types, learning pace), sources, spoken questions, accessible content, adaptive language and the completion threshold. Options outside the customer's package are shown locked. | Every learner's result, progress and learning status, the distribution of results, a filter by group and a CSV export. | One learner's conversation, read only, and how their experience points and learning units grew over the last 30 days. |

| Materials |
|:--:|
| ![Materials tab](docs/screenshots/install/09_materials.png) |
| Index files, web links, content pages, wikis, ILIAS learning modules and glossaries into the brain and decide per object which of them the coach may use. Edited material is sent again by itself (see [Keep material up to date automatically](#keep-material-up-to-date-automatically)). On indexed material, **Knowledge blocks** *(Wissensbausteine)* shows the blocks the coach answers from: correct a block's text or delete a block. Indexing the material again replaces the blocks and these changes. |

### For administrators

| Plan & credits | Status |
|:--:|:--:|
| ![Plan and credits](docs/screenshots/install/04_plan.png) | ![Connection test on the Status tab](docs/screenshots/install/05_test_connection.png) |
| The customer's package, the included AI credits and the price beyond them, the monthly credit limit and the recipients of the warnings. | Connection test, guardrails, and the month's AI credits exactly as the brain reports them. |

- **Monthly credit limit** with banners at 50 %, 75 %, 90 % and 100 % and one e-mail per threshold and month.
- **Guardrails** on every outbound call: kill switch, circuit breaker, monthly limit and rate limit.
- **Demo mode** answers with built-in samples, so every screen can be tried before an API key exists.

## Watch

Explainers from the [Tarsus YouTube channel](https://www.youtube.com/@tarsus-ai/videos) (German):

<table>
  <tr>
    <td align="center" width="33%">
      <a href="https://www.youtube.com/watch?v=JuZLVYBUBLA"><img src="https://img.youtube.com/vi/JuZLVYBUBLA/hqdefault.jpg" alt="Tarsus | So funktioniert die Tarsus Architektur" width="300"></a><br>
      <b>How the Tarsus architecture works</b><br><sub>What happens between a learner's question and the coach's answer</sub>
    </td>
    <td align="center" width="33%">
      <a href="https://www.youtube.com/watch?v=kXTSVUBS9GQ"><img src="https://img.youtube.com/vi/kXTSVUBS9GQ/hqdefault.jpg" alt="E-Learning vs. Rapid Learning" width="300"></a><br>
      <b>E-learning vs. rapid learning</b><br><sub>Why generating the course in the dialogue beats producing it up front</sub>
    </td>
    <td align="center" width="33%">
      <a href="https://www.youtube.com/watch?v=NSif7VgL_w4"><img src="https://img.youtube.com/vi/NSif7VgL_w4/hqdefault.jpg" alt="Tarsus KI-Lerncoach | Bei BZEcom mit Daniel Hobein" width="300"></a><br>
      <b>Tarsus in practice</b><br><sub>The AI learning coach at BZEcom, with Daniel Hobein</sub>
    </td>
  </tr>
</table>

The ideas behind the coach, explained in short articles with videos:

- **[Item response theory with AI](https://tarsus.ai/praxiswissen/item-response-theory)** – why the coach weighs ability and task difficulty instead of counting right answers, and how that picks the next task.
- **[Taxonomies in e-learning](https://tarsus.ai/praxiswissen/dihk-taxonomie-stufen)** – thinking levels and knowledge types after Anderson & Krathwohl, and the "knowledge cube" the coach uses to see strengths, gaps and learning paths.
- **[The learning rate](https://tarsus.ai/praxiswissen/lernrate-adaptives-lernen)** – how adaptive learning updates a learner's level after each answer, and why surprising answers count more.
- **[DQR levels](https://tarsus.ai/praxiswissen/dqr-niveaus)** · **[Avoiding AI hallucinations](https://tarsus.ai/praxiswissen/ki-halluzinationen)** · **[Exam simulations](https://tarsus.ai/praxiswissen/pruefungssimulation-erstellen)** · all articles: [Praxiswissen](https://tarsus.ai/praxiswissen)

## Getting access

The plugin needs a Tarsus brain: the address of the Tarsus server (the *base URL*), an **API key** and a **brain ID** – or, for existing Tarsus customers, a **license key** in place of the brain ID. Tarsus sends these to your organisation; they are not in this repository and not in any release. Tarsus activates keys and brains by hand; there are no private test brains, only a sandbox brain shared by all partners on which every request is billed like any other.

- **Request access:** write to [info@tarsus.ai](mailto:info@tarsus.ai?subject=Tarsus%20for%20ILIAS) or [book an introductory call](https://outlook.office.com/book/Erstgespraech@tarsus.ai/). More about the product on [tarsus.ai](https://tarsus.ai).
- **Try the coach first:** a free account on [zero.tarsus.ai](https://zero.tarsus.ai/) lets you upload your own documents and talk to the coach before anything is installed.
- **On-premise:** Tarsus can also deploy the entire Tarsus stack on your own infrastructure if your organisation requires it. [Talk to us](mailto:info@tarsus.ai?subject=Tarsus%20on-premise).
- **Packages:** Ask Question, Knowledge Test, Build Knowledge or Pay as you grow – see [Packages, AI credits and the monthly limit](#packages-ai-credits-and-the-monthly-limit).

Until a brain is configured the plugin runs in **demo mode** with simulated answers, so administrators and teachers can explore every screen.

## Requirements

- ILIAS **9**, **10**, **11** or **12**, with the PHP version your ILIAS release requires (ILIAS 9: PHP 8.1 or 8.2 · ILIAS 10: 8.2 or 8.3 · ILIAS 11: 8.3 or 8.4 · ILIAS 12: 8.4 or 8.5) and the `curl` extension ILIAS needs anyway.
- Tested: version 2.0.1 on ILIAS 9.25 (PHP 8.1 and 8.2), 10.13 (PHP 8.3), 11.6 (PHP 8.4) and the 12.0 beta (PHP 8.4 and 8.5), each connected to a live Tarsus brain; version 2.0.0 went through every feature with a live brain on ILIAS 10.13.
- Your ILIAS must be able to open HTTPS connections to the Tarsus server (ILIAS' own proxy settings are used).
- ILIAS must be reached over **https://** for spoken questions and the live interaction: browsers allow the microphone only on secure pages.
- ILIAS' cron job (see [Keep material up to date automatically](#keep-material-up-to-date-automatically)).

## Installation

You do not need to know ILIAS. Follow the pictures: the **red boxes** show where to click, the **numbers** show the order. It takes about 15 minutes.

**You need three things:**

1. **The e-mail from Tarsus** with three details: the *base URL*, the *API key* and the *brain ID*. Not there yet? Install anyway – the coach then shows sample answers until you enter them ([Getting access](#getting-access)).
2. **An ILIAS login with administrator rights.** After logging in you see *Administration* in the dark bar on the left.
3. **Someone who can type one command on the server** that ILIAS runs on – usually your IT department or the company that hosts your ILIAS. Send them [part 1](#part-1--put-the-plugin-on-the-server); it takes them two minutes.

Is your ILIAS in German? Everything is in the same place; the German names are given in *(brackets)*.

### Part 1 – Put the plugin on the server

*For whoever looks after the ILIAS server.* Open the server's terminal, copy this one line, paste it and press **Enter**:

```bash
curl -fsSL https://raw.githubusercontent.com/tarsus-ai/ilias-ai-trainer/main/install.sh | sudo bash
```

If it asks for a password, type the password of your server login (nothing appears while you type) and press **Enter**. The command finds ILIAS by itself, downloads the newest Tarsus plugin, puts it into the right folder and tells ILIAS about it. When it says **Done**, part 1 is finished:

![What the terminal shows](docs/screenshots/guide/a01_terminal.png)

The yellow lines only appear when the server has no cron job for ILIAS yet – see [Keep material up to date automatically](#keep-material-up-to-date-automatically).

<details>
<summary><b>It says "ILIAS was not found"? Or you prefer to do it by hand?</b></summary>

**ILIAS was not found:** add your ILIAS folder – the folder that contains the file `ilias.ini.php` – at the end of the command, for example:

```bash
curl -fsSL https://raw.githubusercontent.com/tarsus-ai/ilias-ai-trainer/main/install.sh | sudo bash -s /var/www/ilias
```

**By hand:** the [installer](install.sh) does exactly these steps (ILIAS 10, 11 and 12; in ILIAS 9 the paths have no `public/`):

1. Download `Tarsus-ilias-plugin-<version>.zip` from the [latest release](https://github.com/tarsus-ai/ilias-ai-trainer/releases/latest).
2. Unzip it into `public/Customizing/global/plugins/Services/Repository/RepositoryObject/` inside the ILIAS folder (create the folders if they do not exist yet). The zip contains the folder `Tarsus`.
3. Give the `Tarsus` folder to the user that owns ILIAS' files, for example `sudo chown -R www-data:www-data Tarsus`.
4. In the ILIAS folder, run `composer du` as the user that owns ILIAS' `vendor` folder, for example `sudo -u www-data composer du`. On a server with several PHP versions, start composer with the one your ILIAS uses, for example `sudo -u www-data php8.4 "$(command -v composer)" du`.

</details>

### Part 2 – Switch it on in ILIAS

Everything from here happens in your web browser.

**1.** Open your ILIAS and log in with the administrator account: user name (1), password (2), **Login** (3).

![Log in](docs/screenshots/guide/b01_login.png)

**2.** In the dark bar on the left, click **Administration** (1), then **Extending ILIAS** (2) *(ILIAS erweitern)*.

![Administration, then Extending ILIAS](docs/screenshots/guide/b02_admin.png)

**3.** Click **Plugins** (3).

![Plugins](docs/screenshots/guide/b03_plugins_link.png)

**4.** You see **Tarsus** in the list. Click the small arrow at the right of its row (1), then **Install** (2) *(Installieren)*.

![Install](docs/screenshots/guide/b04_install.png)

**5.** Click the small arrow again (1), then **Activate** (2) *(Aktivieren)*.

![Activate](docs/screenshots/guide/b05_activate.png)

**6.** Click the small arrow once more (1), then **Configure** (2) *(Konfigurieren)*.

![Configure](docs/screenshots/guide/b06_configure.png)

**7.** Copy the three details from the Tarsus e-mail into the boxes – exactly, without spaces at the start or the end: **Base URL** (1) *(Basis-URL)*, **API key** (2) *(API-Schlüssel)* and **Brain ID** (3) *(Brain-ID)*.

![The three details from the e-mail](docs/screenshots/guide/b07_connection.png)

> You are an existing Tarsus customer and got a *license key*? Put it into **License key**, just below, and leave the brain ID empty. Use the API key from the same e-mail, not the API key of your Tarsus account: a license key works only together with the API key it was issued for.

**8.** Scroll down and remove the tick at **Mock mode (demo)** (4) *(Mock-Modus (Demo))*. While it is ticked, the coach only shows sample answers.

![Remove the tick at Mock mode](docs/screenshots/guide/b08_demo_off_save.png)

**9.** Click **Save** (5) *(Speichern)* at the end of the form.

![Save at the end of the form](docs/screenshots/guide/b08b_save.png)

**10.** Click **Plan & credits** (1) *(Plan & Credits)* and choose the package of your Tarsus contract (2). Then click **Save** (3) at the end of the form.

![Choose the package](docs/screenshots/guide/b09_plan.png)

![Save at the end of the form](docs/screenshots/guide/b09b_save.png)

**11.** Click **Status** (1), then **Test connection** (2) *(Verbindung testen)*. A green message (3) means: Tarsus is connected. A red message? See [If something does not work](#if-something-does-not-work).

![Test the connection](docs/screenshots/guide/b10_test_connection.png)

The plugin is ready. Now give a course its coach.

**12.** Open the course in which learners should use the coach (click **Repository** in the dark bar on the left to find it) and click **Add New Object** (1) *(Neues Objekt hinzufügen; in ILIAS 9: Add New Item)*.

![Add New Object](docs/screenshots/guide/b11_add_new_object.png)

**13.** Click **Other** (2) *(Weitere)*, then **Tarsus** (3).

![Other, then Tarsus](docs/screenshots/guide/b12_other_tarsus.png)

**14.** Type a name, for example *Learning coach* (1), and click **Add Tarsus** (2) *(Tarsus hinzufügen)*.

![Name, then Add Tarsus](docs/screenshots/guide/b13_title.png)

**15.** Click **Settings** (1) *(Einstellungen)* and tick **Online** (2). Then click **Save** (3) at the end of the form. Learners cannot see the coach until you do this.

![Switch it online](docs/screenshots/guide/b14_online.png)

![Save at the end of the form](docs/screenshots/guide/b14b_save.png)

**16.** Click **Materials** (1) *(Materialien)*. You see the files, links and pages of the course. Click **Index** (2) *(Indexieren)* next to each one the coach should learn from.

![Index the material](docs/screenshots/guide/b15_index.png)

**17.** Tarsus now reads the material; this takes a few minutes. Click **Sync this page with the brain** (3) *(Diese Seite mit dem Brain abgleichen)* now and then, until the status says **Indexed** (4) *(Indexiert)*. Then click **Include all indexed on this page** (5) *(Alle Indexierten dieser Seite einbeziehen)*.

![Include the material](docs/screenshots/guide/b16_include.png)

**Done!** Your learners now find the coach in the course and can ask their first question:

![What learners see](docs/screenshots/guide/b17_done.png)

Teachers additionally see the buttons **Settings**, **Evaluation** and **History** above the coach.

### Keep material up to date automatically

*For your IT.* The plugin has a background job, **Tarsus: synchronise the brain**, that runs every 15 minutes. When a teacher uploads a new version of a file, edits a page or changes a link, it removes the old version from Tarsus and sends the new one; material deleted in ILIAS is removed from Tarsus too. The job switches itself on, but ILIAS only runs such jobs when the server starts them – most ILIAS servers already do.

To check, open **Administration › System Settings and Maintenance › General Settings** *(Systemeinstellungen und Wartung › Allgemeine Einstellungen)* and the tab **Cron Jobs** *(Cron-Jobs)*. Half an hour after the installation, the Tarsus row should show a recent time:

![The Tarsus job among ILIAS' cron jobs](docs/screenshots/install/10_cron.png)

If it stays empty, set up ILIAS' cron job once on the server. Replace `root` with the login of an ILIAS administrator and `default` with your client ID – the name of the folder in `/var/www/ilias/public/data` (ILIAS 9: `/var/www/ilias/data`):

```bash
echo '*/15 * * * * www-data /usr/bin/php /var/www/ilias/cli/cron.php run-jobs root default' | sudo tee /etc/cron.d/ilias
```

In ILIAS 9 the file is `cron/cron.php` instead of `cli/cron.php`. Without the job, changed material is sent again when a teacher opens the *Materials* tab, or with **Re-index** *(Neu indexieren)* there.

## Updating

1. Run the command from [part 1](#part-1--put-the-plugin-on-the-server) again. It keeps the version you have in `/tmp` and puts the newest one in its place. Updating by hand? Do steps 1 to 4 under *by hand* in part 1 again – `composer du` (step 4) belongs to every update.
2. In ILIAS, open **Administration › Extending ILIAS › Plugins**, click the small arrow next to **Tarsus** and choose **Update** *(Aktualisieren)*. Click the arrow again and choose **Refresh Languages** *(Sprachen neu laden)*.

Your settings, the indexed material and the learners' figures are kept. The [changelog](CHANGELOG.md) lists what changed in each version.

## If something does not work

| What you see | What to do |
|---|---|
| Tarsus is not in the plugin list | Run the command from [part 1](#part-1--put-the-plugin-on-the-server) again and check that it ends with **Done**. If it shows a red ✘, the line says what is missing. |
| *Test connection* says the API key or brain is not accepted | Copy the API key and brain ID again from the e-mail, without spaces, and save. If it persists, ask Tarsus whether the key is activated. |
| *Test connection* says Tarsus cannot be reached | Your server may not reach the internet. Ask your IT to allow HTTPS connections from the ILIAS server to the Tarsus address; if ILIAS uses a proxy, enter it in ILIAS' proxy settings. |
| Learners read *The course materials are still being prepared* | Nothing is indexed and included yet, or Tarsus is still reading it. Check the *Materials* tab ([part 2, steps 16 and 17](#part-2--switch-it-on-in-ilias)) and wait a few minutes. |
| The microphone button is missing or does nothing | Use ILIAS over `https://`, and allow the microphone when the browser asks. Spoken questions and the live interaction can also be switched off in the teacher's *Settings*. |
| The coach still uses an old version of a file or page | The background job sends changed material again within 15 minutes ([Keep material up to date automatically](#keep-material-up-to-date-automatically)). To do it at once, click **Re-index** (*Neu indexieren*) on the *Materials* tab. A web link is read once: if only the page behind the same address changes, click **Re-index**. |
| The command says *GitHub could not be reached* | The server cannot reach the internet. Download the zip on another computer and copy it to the server – see *by hand* under [part 1](#part-1--put-the-plugin-on-the-server). |
| The command says *Composer was not found* | Composer is the tool ILIAS was installed with. Ask whoever installed ILIAS to run `composer du` in the ILIAS folder. |
| The command says *No PHP on this server fits this ILIAS* | Your ILIAS needs another PHP version than the ones the installer found; the line says which. Follow the steps *by hand* under [part 1](#part-1--put-the-plugin-on-the-server), with the PHP your ILIAS uses. |
| A red message about the monthly limit | The month's AI credits reached the limit set on *Plan & credits*. Raise the limit there, or wait for the next month. |

The plugin writes the details of every failed call to the ILIAS log (never the API key).

## Configuration

*Administration › Extending ILIAS › Plugins › Tarsus › Configure* has five tabs:

| Tab | What it holds |
|---|---|
| **Settings** | Connection to the brain (base URL, API key, brain ID, and the license key of an existing Tarsus customer), demo mode, the coach's name and avatar, voice, guardrails (kill switch, rate limit), and the help links shown behind the help button – one `Title \| URL` per line. |
| **Plan & credits** | The booked package, the included AI credits and the price beyond them, the monthly limit and the recipients of the warnings (see below), plus the features per package of the partner agreement. |
| **Brains** | The brains the API key can reach; activate the one this installation should use. |
| **Deletions** | Material withdrawals the brain has not confirmed yet. |
| **Status** | Connection test, customer type (partner customer or Tarsus license key), booked package, guardrail state, the month's AI credits as the brain reports them (with a refresh button and the breakdown by service) and the cost beyond the included amount. |

Changing the connection – leaving demo mode, another server, another brain ID or license key – sends the material the previous brain held to the new one by itself; the configuration page says how many.

## Packages, AI credits and the monthly limit

The package the customer booked is recorded on the *Plan & credits* tab. The plugin implements the rules of the [Tarsus partner agreement](https://tarsus.ai/impressum/partnervereinbarung): a customer reaches only the features of the booked package, and existing Tarsus customers are recognised by their license key. The figures are editable for custom agreements.

**Features per package** – each package contains the one before it:

| Feature | Ask Question | Knowledge Test | Build Knowledge | Pay as you grow |
|---|:--:|:--:|:--:|:--:|
| Ask a question: the AI answers from the documents | ✓ | ✓ | ✓ | ✓ |
| Test knowledge: the AI creates and marks quizzes | – | ✓ | ✓ | ✓ |
| Build knowledge: the coach explains step by step | – | – | ✓ | ✓ |
| Audio explainer in the coach | – | – | ✓ | ✓ |
| Spoken questions (voice input) | – | – | ✓ | ✓ |
| Agent mode (AI-driven interaction type) | – | – | ✓ | ✓ |
| Live interaction | – | – | ✓ | ✓ |

The package is enforced everywhere: features outside it are locked in the object settings, hidden from the learner's mode switch and refused by the server. While no package is set on a live connection, the configuration pages say so – until then Build Knowledge is assumed.

**AI credits come from the brain only.** Tarsus counts the AI credits of every request itself (fractions included – a step can cost 1.57 credits) and reports them per brain. The plugin fetches this figure – at most once a minute while people use the coach, from the cron job, and with *Refresh usage from the brain* on the *Status* tab – and uses it for the monthly limit, the warnings and the cost. It does not count or estimate credits itself. What each kind of request costs is decided by Tarsus; the public overview is at [tarsus.ai/ki-interaktionen](https://tarsus.ai/ki-interaktionen). A higher **thinking level** (1–4, set per object, 4 by default) gives more thorough answers and costs more credits.

- The subscription packages include 100,000 AI credits per **calendar month** (editable); Pay as you grow includes none. Included credits do not carry over. Credits beyond them are charged at the agreed price (0.32 EUR flat for partner customers unless agreed otherwise).
- **License key:** an existing Tarsus customer enters the license key next to the API key. Every call then carries the API key and the license key – and no brain ID, the two forms never mix – and the status pages show that Tarsus bills this customer directly; no partner price is applied.
- The **monthly limit** is the most AI credits the installation may spend per calendar month. It defaults to the included amount; `0` means no limit. Once it is reached, AI requests are refused with a clear message for learners and a banner for teachers and administrators. Tarsus enforces the limit as well: every request that costs AI credits carries it, so Tarsus refuses the request itself once the brain's credits this month reach it – also in the minute between two of the plugin's checks of the figure, for example when many learners ask at the same moment. At 50 %, 75 %, 90 % and 100 % a banner appears and one e-mail per threshold and month goes to the configured recipients (or the installation's administrator address). Raising the limit takes effect at once; lowering it shows what has already been used and asks for confirmation.

## Interaction types

Each object has an interaction type, sent to the brain as `interaction_type` with every generate call:

- **trainer-driven** – the coach answers with text, formulas, tables, pictures and the usual question widgets.
- **ai-driven** – the coach may additionally answer with HTML pages: animations, simulations, small tools (a rotating cylinder whose volume follows the sliders, a capacitor discharge curve with a marker, a diagram of a process, …), both in *Ask a question* and in *Build knowledge*.

Pages are rendered in an `<iframe sandbox="allow-scripts allow-forms allow-pointer-lock">` with `srcdoc`, so they can run their scripts but cannot reach ILIAS, its cookies or the surrounding page. They size themselves to their content; an *Enlarge* button opens a page in a dialog. The page of the **live interaction** runs sandboxed too (`sandbox="allow-scripts allow-forms"`). Browsers give a sandboxed page no microphone, so the plugin's own script records it (only while a call runs, and only for that frame) and hands the sound over through a message channel; a small script placed first in the call page stands in for the microphone there. A call that starts in another tab ends the running one. AI-driven interaction and the live interaction are available on the Build Knowledge and Pay as you grow packages.

## Result and progress

Tarsus reports experience points (XP), learning units and the progress of every learner. The plugin shows XP and learning units as they are, and turns them into a **result in percent** for ILIAS – the figure in ILIAS' learning progress, the *Evaluation* panel and the CSV export. Which figures count depends on the modes active in an object (a mode is active when it is enabled in the settings and allowed by the package):

| Active modes | Result (ILIAS learning progress, %) | Progress (for *completed*) |
|---|---|---|
| Test knowledge only | XP earned in percent of all XP | the brain's practice progress |
| Build knowledge only | learning units completed in percent | the brain's learning progress |
| Test and Build knowledge | XP earned in percent of all XP | learning units completed in percent |
| Neither (Ask a question or Live interaction only) | – | – (read-only activity) |

A learner counts as completed once the progress reaches the object's completion threshold. A result that falls back to 0 – after *Reset chat history*, or a connection to another brain – is written to ILIAS as well. Figures are recomputed when the package or the modes change.

## Accessibility: screen readers and keyboard

The coach works **without a mouse** and **with screen readers** (NVDA, JAWS, VoiceOver, TalkBack). It is built to WCAG 2.2 level AA and follows the WAI-ARIA patterns for dialogs, radio groups and live regions – in every mode, in the teacher's panels, on the material list and in the plugin's forms. Automated checks find no violations (see *How it was checked* below). An audit by an accessibility expert – needed for a formal report under EN 301 549 or Germany's BITV 2.0 – has not been done yet (see *Not covered yet*).

**What it looks like** – taken with the keyboard alone, version 2.2.1 on ILIAS 10:

| The first stop in the coach | Right: in words and a ✓ | Wrong: in words, a ✗ and the right answer |
|:--:|:--:|:--:|
| ![The keyboard focus on the link "Skip to the input field", with a clear focus ring](docs/screenshots/a11y/a11y_skip.png) | ![A question after Check: the chosen answer True with a tick, the verdict "Correct! Well spotted." with the focus on it](docs/screenshots/a11y/a11y_verdict_right.png) | ![A question after Check: the chosen answer 54 with a cross, the verdict "Not quite. The right answer is: 56" with the focus on it](docs/screenshots/a11y/a11y_verdict_wrong.png) |
| **Skip to the input field**, with its focus ring | The focus moves to the verdict | Never a colour alone |

| A side panel is a dialog | Before a step that cannot be undone |
|:--:|:--:|
| ![The sources panel open as a dialog, the keyboard focus on its Close button](docs/screenshots/a11y/a11y_dialog.png) | ![The coach's dialog "The running conversation will end. Continue?" with the keyboard focus on Cancel](docs/screenshots/a11y/a11y_confirm.png) |
| The focus moves in, <kbd>Tab</kbd> reaches **Close**, <kbd>Esc</kbd> closes it | The focus starts on **Cancel**, <kbd>Esc</kbd> cancels |

**Keys**

| Key | What it does |
|---|---|
| <kbd>Tab</kbd> / <kbd>Shift</kbd>+<kbd>Tab</kbd> | Next / previous control. The first stop in the coach is **Skip to the input field** *(Zum Eingabefeld springen)*. |
| <kbd>Enter</kbd> | In the input field: sends the question. On a button: presses it. On a picture: enlarges it. |
| <kbd>Shift</kbd>+<kbd>Enter</kbd> | A new line in a question. |
| <kbd>Space</kbd> | Presses a button, ticks a checkbox. |
| Arrow keys | Choose an answer option of a question. |
| <kbd>Esc</kbd> | Closes a side panel, a picture or the help; in a confirmation dialog, it cancels. In the input field: drops the *Ask about this* reference. |

**What a screen reader says**

- The coach is a region called *AI trainer*. The conversation has a heading, and so has every card – your question, each question and each learning unit – so heading navigation (<kbd>H</kbd> in NVDA and JAWS) jumps from card to card.
- After you send a question: "Tarsus is working on it." Then the answer is read out. Formulas are read as their TeX (`a^2 + b^2 = c^2`); on the card they are MathML, which screen readers with math support (NVDA with MathCAT, JAWS, VoiceOver) read as mathematics.
- Switching the mode says the mode and the next step: "Test knowledge. The button “Start” brings the next step."
- A new question gets the keyboard focus – "Question, Knowledge, easy" – and is read out. The options say their place: "Mars, radio button, 2 of 4".
- **Check** puts the focus on the verdict – "Correct.", "Not correct." or "Partly correct: 60 %" – and reads the feedback, the experience points and the result. Right and wrong are words and a ✓ or ✗, never a colour alone. Pressing **Check** with nothing chosen says so and puts the focus on the first open field.
- In a learning unit, the focus goes to the slide's title and the slide is read. **Next** says "Slide 2 of 5" and reads the slide; the focus stays on the button.
- Side panels (sources, settings, evaluation, history, knowledge blocks) are dialogs: the focus moves in, <kbd>Tab</kbd> stays inside, <kbd>Esc</kbd> closes them and the focus returns to the button that opened them. Pictures and enlarged pages are dialogs too.
- Before a step that cannot be undone – ending a running live conversation by switching the mode, removing material on the *Materials* tab – the coach asks in a dialog: the focus starts on **Cancel** *(Abbrechen)*, <kbd>Tab</kbd> stays inside, <kbd>Esc</kbd> cancels and the focus returns to the button. **Reset chat history** asks in ILIAS's own confirmation dialog. Deleting a knowledge block asks inside the block: the focus starts on **Cancel** *(Abbrechen)*, <kbd>Esc</kbd> keeps the block.
- While Tarsus answers, the input field keeps the focus; you never lose your place.

**For teachers:** switch on **Accessible content** *(Barrierefreie Inhalte)* in the object's settings. Tarsus then describes in words what pictures, diagrams and simulations show, so learners who cannot see them get the same information.

For learners who find the language hard, switch on **Adaptive language** *(Adaptive Sprache)* in the same place. When a learner's own words show that the language is hard for them, Tarsus uses much simpler language – down to a very basic level – in *Ask a question*, *Build knowledge* and *Live interaction*, without asking them.

**Live interaction:** the call itself runs in a page Tarsus provides. Starting it, its frame and the mode around it work with the keyboard and are labelled; the focus moves into the call's frame when it starts.

**How it was checked (version 2.2.1):** [axe-core](https://github.com/dequelabs/axe-core) (WCAG 2.0, 2.1 and 2.2, levels A and AA, plus best practices) on every screen – question and answer, sources, a question before and after **Check**, learning units, live interaction, the teacher's settings and evaluation panels, the material list, the confirmation dialogs (the coach's and ILIAS's for **Reset chat history**) and the forms for the object's settings, the plugin's configuration and the plan – reports no violations on ILIAS 9, 10, 11 and 12. A keyboard-only run checks where the focus lands – after a new question, after **Check**, in a learning unit, after closing a panel or a dialog. A keyboard-only session was recorded with a virtual screen reader ([Guidepup](https://github.com/guidepup/virtual-screen-reader)); an excerpt:

```text
Tab                link, Skip to the input field
Enter              textbox, Ask a question about the course materials…
(question, Enter)  Tarsus is working on it.
                   Tarsus answers: … A formula for good measure: a^2 + b^2 = c^2
Enter on "Start"   Question, Knowledge, easy (heading) – Which planet is known as the Red Planet?
Tab, Tab           radio, Venus, not checked, 1 of 4
Arrow down         radio, Mars, 2 of 4
Tab, Enter         Correct. (heading) – Correct! Well spotted. 2 / 12 XP, Result 17 %
Enter on "View sources"   dialog, References, modal
Esc                button, View sources
```

**Not covered yet**

- Tests by people with NVDA, JAWS, VoiceOver and TalkBack – the session above uses a virtual screen reader.
- The WCAG criteria that need a person's judgement, for example whether labels, instructions and messages are clear.
- Zoom to 400 % (320 pixels wide), wider text spacing and Windows' high-contrast mode.
- What Tarsus generates: AI-driven pages, simulations and the live call page. The plugin shows them but cannot check them; with *Accessible content* on, Tarsus describes them in words.

Found something that does not work with your screen reader? Please [open an issue](https://github.com/tarsus-ai/ilias-ai-trainer/issues) – it is fixed with priority.

## Data and privacy

- The plugin talks to the brain over HTTPS only; every call carries the installation's API key and brain ID – or, for an existing Tarsus customer, the API key and the license key – and passes the guardrail pipeline (kill switch → circuit breaker, which opens after five consecutive outages for five minutes → monthly credit limit → rate limit). Refusals from Tarsus are shown with their own clear message and do not trip the breaker; nothing is retried blindly.
- The plugin keeps its data in seven tables (`rep_robj_xtar_*`): plugin configuration (including the plan, the limit and the brain's usage figure), the settings of each object, the index map of the material sent to the brain, the inclusions per object, the latest figures per learner, a log of the requests sent, and the guardrail state. Uninstalling the plugin drops them.
- Learners are sent to the brain under a **pseudonym** – an HMAC of the ILIAS user id with a secret generated at installation – together with their display name and interface language. The conversation itself lives in the brain. *Reset chat history* erases the learner's own conversation in the brain and the local figures. A spoken question is sent to Tarsus as audio to be transcribed.
- When an ILIAS user account is deleted, the background job ([Keep material up to date automatically](#keep-material-up-to-date-automatically)) erases the account's conversations in the brain and its figures in the plugin, and removes the user id from the log of requests (the counts stay, without the person).
- Interactive pages and the live call page from the brain run sandboxed (see above) and are never stored in ILIAS beyond the conversation history the brain returns.
- The coach does not search the internet: it generates explanations and answers exclusively from the documents your organisation provides. Tarsus stores your content at Microsoft Azure in Germany, GDPR-compliant – and the entire stack can be deployed on-premise on request ([Getting access](#getting-access)).
- [PRIVACY.md](PRIVACY.md) lists the personal data the plugin keeps, shows and deletes, following ILIAS's guide for it.

## Development

```
plugin.php                 plugin id, version and ILIAS range
classes/                   ILIAS entry points (plugin, object, GUI, access, list GUI, config GUI)
src/                       namespace TarsusIlias
  Activity/                settings, didactics, conversation state, scoring
  Client/                  HTTP client, demo (mock) client, client factory
  Cron/                    the synchronisation job
  Guardrail/               kill switch, breaker, budget, rate limit
  Index/, Material/        material discovery and indexing state machine
  Output/                  views, shaper of brain responses, media checks, icons
  Service/                 learner, teacher and settings endpoints (AJAX), messages
  Support/                 configuration, package (Plan), budget, help links, ILIAS glue
sql/dbupdate.php           database steps
templates/                 CSS, JavaScript, images and the demo mode's pages
  js/src/                  the coach's script as ES6 modules
  js/dist/tarsus.js        the script ILIAS loads, bundled from js/src with Rollup
  js/vendor/, vendor/katex/  the bundled Markdown renderer and KaTeX's stylesheet and fonts
build/markdown/            the renderer's sources: React-Markdown's pipeline with KaTeX (npm ci && npm run build)
lang/                      ilias_en.lang, ilias_de.lang
tests/                     PHPUnit tests (not in the release zip)
docs/screenshots/          the screenshots in this README
```

- **Demo mode** (default after installation) makes the whole interface usable without a brain: the demo client answers with fixed samples for every call, including interactive pages, a demo live page and sources. All demo brain names start with `mock-`.
- **Unit tests** cover the package rules, the pricing of the month, the credentials every call carries (API key with brain ID, or with license key) the monthly limit carried by the calls that cost AI credits, and the knowledge blocks (the calls to Tarsus, the checks before a block is changed or deleted, the answers when Tarsus refuses). They need the interfaces of an ILIAS checkout (PHPUnit 10 or 11 ships with ILIAS 10 and 11): `ILIAS_ROOT=/path/to/ilias php /path/to/ilias/vendor/composer/vendor/bin/phpunit -c phpunit.xml`.
- Version 2.0.0 was tested end to end with Playwright in ILIAS 10.13 against a live Tarsus brain: clean install from the release zip, all four modes, spoken questions, sources, AI-driven pages, the live call, the teacher panels, re-sending edited material, reset, the learning progress and the usage figures.
- Version 2.0.1 ran the same walk-through in demo mode on ILIAS 9.25 (PHP 8.1 and 8.2), 10.13 (PHP 8.3), 11.6 (PHP 8.4) and the 12.0 beta (PHP 8.4 and 8.5) – update from 2.0.0, the four modes, sources, the teacher panels and reset – with every PHP message from the plugin's files recorded, deprecation notices included: none.
- Version 2.1.0 renders Tarsus's texts with React-Markdown's pipeline and KaTeX. The renderer was compared with React-Markdown itself (identical output for 36 sample texts: formulas, tables, lists, links, HTML, footnotes), and the demo walk-through plus a check of tables, formulas, KaTeX's fonts, answer options with formulas and unsafe input ran on ILIAS 9.25, 10.13, 11.6 and the 12.0 beta, updated from 2.0.1 with **Update** in the plugin list.
- Version 2.2.0 follows ILIAS's development rules: forms and dialogs of ILIAS's UI framework, the coach's script as ES6 modules, calls through ilCurlConnection, uploads through ILIAS's upload service. PHPStan with ILIAS's own rules against ILIAS 9 to 12 finds only the cron classes of the other ILIAS versions and, on ILIAS 12, the object's tabs, for which ILIAS has no replacement yet; php-cs-fixer and ESLint with ILIAS's configurations find nothing. The old and the new forms store identical values for the same input. The update from the published 2.1.2 zip (also without `composer du`), the demo walk-through, the Markdown checks and the accessibility audit – now also over the forms and dialogs – ran on ILIAS 9.25, 10.13, 11.6 and the 12.0 beta, the walk-through also with ILIAS 9 on PHP 8.1 and ILIAS 12 on PHP 8.5, without a single PHP message from the plugin's files.
- Version 2.2.1 ran the demo walk-through, the Markdown checks and the accessibility audit again on ILIAS 9.25, 10.13, 11.6 and the 12.0 beta; the update from the published 2.2.0 zip with the installer and **Test connection** against the real Tarsus (right key, made-up key, no connection) were checked on all four.
- Version 2.2.2 was checked against the real Tarsus on ILIAS 10.13: with a limit of 1 credit, Tarsus refused a question and a live conversation with the limit message before any AI work – the brain's credits did not change; with the installation's own limit, the request went through. The unit tests ran on ILIAS 9, 10, 11 and 12.
- Version 2.3.0 adds the knowledge blocks. The 72 unit tests ran on ILIAS 10 and 11 (PHP 8.3); php-cs-fixer and ESLint with ILIAS's configurations find nothing. The panel was checked with Playwright in Chromium against the plugin's own view, script, styles, texts and manager API with the demo brain – not yet inside a full ILIAS site: opening it, changing a block (an empty text refused), deleting blocks down to the last one, the keyboard (Tab stays in the panel, Escape cancels and closes, the focus returns), a phone-sized screen and the German texts, without a PHP message or a message in the browser's console. axe-core (WCAG 2.0, 2.1 and 2.2, levels A and AA, plus best practices) finds nothing in any state of the panel, and every text in it has a contrast of at least 5:1.
- Version 2.4.0 adds adaptive language. The 91 unit tests ran on ILIAS 10 and 11 (PHP 8.3), 19 of them new for the option: the checkbox in every package, the object's row in the database, a copy of the object, and the field sent to Tarsus in every mode. Each of 25 deliberate mistakes in the new code made at least one of them fail. The new database step ran the way ILIAS runs it, against a stand-in database: steps 1 to 10 run exactly as before, step 11 only adds the column and changes nothing when it runs again. php-cs-fixer with ILIAS's configuration finds nothing. The settings form was not yet clicked through inside a full ILIAS site.
- Version 2.4.1 switches *Send* off until the coach's script has started. The 93 unit tests ran on ILIAS 10 and 11 (PHP 8.3), two of them new: the page as sent has exactly one *Send*, switched off, and every other button is a plain button. php-cs-fixer and ESLint with ILIAS's configurations find nothing. On an ILIAS 10.13 site with the published 2.4.0 zip, Playwright in Chromium held the script back: a click on *Send*, or Enter on it, led to *The requested page could not be found.* and the typed question was lost, for the administrator and for a learner. After the update to 2.4.1 (new files, `composer du`, **Update**), *Send* stays off until the script has started: a click or Enter changes nothing and the typed text stays; once the script runs, *Send* switches on and sends as before; without the script the page stays as it is. On a slow line (400 kbit/s, nothing cached) about 230 clicks during a minute of loading never left the page, and a burst of clicks (about 60 a second) from before the start until seconds after it sent the question exactly once, for the administrator and for a learner. Every control of the input area – 98 states across four set-ups (all four modes, the Ask package, the kill switch, a coach without material) for a learner and the administrator – was identical before and after the update, and the update left the plugin's tables unchanged. Deliberately broken versions are caught: the 2.4.0 page with the new script, and a script that never switches *Send* on. The 2.4.1 page with a cached 2.4.0 script works too, because that script already switches *Send* on when it sets the input mode.
- **The coach's script** follows ILIAS's JavaScript rules: ES6 modules in `templates/js/src`, checked with ILIAS's ESLint configuration (Airbnb) and bundled with Rollup into `templates/js/dist/tarsus.js`, as ILIAS does with its own scripts. In `templates/js`: `npm ci` once, then `npm run lint` and `npm run build`; commit the rebuilt bundle with the modules.
- A version bump needs `composer du` before ILIAS offers **Update** in the plugin list.
- **Releases** are published by the [Release workflow](.github/workflows/release.yml): bump `$version` in `plugin.php`, add the version's section to `CHANGELOG.md` and push to `main` – the workflow tags the commit, builds `Tarsus-ilias-plugin-<version>.zip` with `git archive` (repository-only files such as `docs/` are left out) and creates the GitHub release with the changelog section as notes.

Issues and pull requests are welcome.

## Acknowledgements

Our thanks go to **Fred Neumann**, **Martin Studer** and **Lars Egger** for all the years of support in the ILIAS world – this plugin stands on what they built and shared.

## Licence

GPL-3.0-or-later – see [LICENSE](LICENSE). © 2026 Tarsus GmbH, [tarsus.ai](https://tarsus.ai).

<p align="center"><sub>Our goal is to make high-quality education as accessible as Netflix.</sub></p>
