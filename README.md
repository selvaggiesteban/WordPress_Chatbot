<div align="center">

# 💬 WordPress Chatbot

**Hybrid AI chatbot for WordPress — Google Gemini answers, a built-in Q&A knowledge base, and WhatsApp handoff in one lightweight floating widget.**

[![WordPress](https://img.shields.io/badge/WordPress-5.8%2B-21759B?logo=wordpress&logoColor=white)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Version](https://img.shields.io/badge/Version-1.0.0-brightgreen)](CHANGELOG)
[![License](https://img.shields.io/badge/License-GPL--2.0%2B-blue)](LICENSE)
[![AI](https://img.shields.io/badge/AI-Google%20Gemini-8E75B2)](https://aistudio.google.com/app/apikey)

[Features](#-features) · [Installation](#-installation) · [Configuration](#%EF%B8%8F-configuration) · [Knowledge Base](#-knowledge-base) · [Developer Reference](#-developer-reference) · [FAQ](#-faq)

</div>

---

## 📖 Overview

**WordPress Chatbot** adds a fully configurable floating chat assistant to any WordPress site. It combines three response strategies so you always stay in control of what visitors hear:

| Mode | Behavior |
|------|----------|
| 🤖 **Hybrid** *(default)* | Answers from your Q&A knowledge base when keywords match; falls back to Google Gemini for free-form questions |
| 🧠 **AI only** | Every message is sent to Google Gemini with your custom system prompt |
| 📚 **Manual only** | Only curated Q&A answers are used — no AI calls, zero API cost |

When the bot can't help (or the visitor prefers a human), a **WhatsApp button** hands the conversation over to your sales team.

## ✨ Features

- **Google Gemini integration** — `gemini-1.5-flash` via the Generative Language API with a fully editable system prompt (personality, rules, tone).
- **Built-in knowledge base** — unlimited question/answer pairs organized by topic, with comma-separated keywords for smart matching. No external vector DB, no extra plugins.
- **Keyword scoring engine** — ranks topics by how many of their keywords appear in the visitor's message and shows the best match first.
- **Topic quick-reply buttons** — unique topics from your knowledge base automatically render as one-tap buttons inside the chat.
- **WhatsApp fallback** — configurable international number renders a `wa.me` button in the chat header.
- **Full UI customization** — chat title, welcome message, primary color (color picker), position (bottom-left / bottom-right), and avatar (🤖 robot, 🧠 AI, or custom image from the Media Library).
- **Protected document storage** — on activation the plugin creates `wp-content/uploads/wp-chatbot-docs/` with an `.htaccess` that denies all direct access to PDFs (for knowledge-base documents).
- **Secure by default** — nonce-protected AJAX, input sanitization (`sanitize_text_field`, `wp_kses_post`), output escaping (`esc_html`, `esc_attr`, `esc_url`), and `ABSPATH` guards in every file.
- **Zero dependencies** — plain PHP + jQuery (bundled with WordPress). No build step, no external libraries.

## 🧩 How it works

```
Visitor message
      │
      ▼
┌─────────────────────────────────────────────┐
│  AJAX: wp_chatbot_query  (nonce-checked)    │
└─────────────────────────────────────────────┘
      │
      ├─ question_id? ──────────► return exact Q&A answer
      ├─ topic? ────────────────► return question list for topic
      └─ free text?
            │
            ▼
   ┌────────────────┐   match    ┌──────────────────────┐
   │ Keyword scoring│ ─────────► │ Q&A answer / list    │
   │ (knowledge base)│           └──────────────────────┘
   └────────────────┘
            │ no match (modes: hybrid / ai)
            ▼
   ┌────────────────────────────┐
   │ Google Gemini 1.5 Flash    │
   │ system prompt + message    │
   │ temp 0.7 · topK 40 · topP  │
   │ 0.95 · max 1024 tokens     │
   └────────────────────────────┘
            │
            ▼
   Bot reply (or WhatsApp handoff)
```

## 📦 Requirements

| Requirement | Version |
|-------------|---------|
| WordPress | 5.8 or newer |
| PHP | 7.4 or newer |
| Google Gemini API key | Free tier works ([get one here](https://aistudio.google.com/app/apikey)) — required only for AI/Hybrid modes |

## 🚀 Installation

1. **Upload** — copy the `wordpress-chatbot` folder to `wp-content/plugins/`, or upload the zip via **Plugins → Add New → Upload Plugin**.
2. **Activate** — activate *WordPress Chatbot* from the plugins list. The secure document directory is created automatically.
3. **Configure** — open the new **Chatbot** menu in the wp-admin sidebar and set your Gemini API key, mode, and WhatsApp number.
4. **Done** — the floating widget appears on the front end of every page immediately.

## ⚙️ Configuration

All settings live under **Chatbot** in the admin sidebar, organized in four tabs:

### General
| Setting | Description |
|---------|-------------|
| Operating mode | `Hybrid` (AI + Q&A), `AI only`, or `Manual only` (Q&A) |
| WhatsApp (fallback) | International number without symbols, e.g. `5491112345678` |
| Welcome message | First bubble visitors see when opening the chat |

### Gemini AI
| Setting | Description |
|---------|-------------|
| API key | Google AI Studio key. Stored in `wp_chatbot_settings` and masked in the admin form |
| System prompt | Defines the bot's personality and rules (e.g. *"You are the support assistant of ACME, you only answer about our products…"*) |

### Knowledge Base
See [Knowledge Base](#-knowledge-base) below.

### Design & UI
| Setting | Description |
|---------|-------------|
| Chat title | Header title of the chat window |
| Primary color | WordPress color picker; applied via CSS custom property `--wp-chatbot-color` |
| Position | `bottom-right` (default) or `bottom-left` |
| Bot avatar | 🤖 Robot, 🧠 AI emoji, or a custom image selected from the Media Library |

## 📚 Knowledge Base

Each Q&A pair has four fields:

| Field | Purpose | Example |
|-------|---------|---------|
| `topic` | Groups questions; rendered as a quick-reply button | `Shipping` |
| `question_label` | Short question shown as a clickable button | `How long does shipping take?` |
| `keywords` | Comma-separated triggers that match free-text messages | `shipping, delivery, courier, dispatch` |
| `answer` | The bot's reply (allows safe HTML via `wp_kses_post`) | `Standard shipping takes 3–5 business days.` |

**Matching logic:** the plugin lowercases and trims the visitor's message, then scores every topic by the number of its keywords found inside the message. The highest-scoring topic wins; its question list is shown to the visitor. If nothing matches, Hybrid/AI modes fall through to Gemini.

Pairs are stored in the `wp_chatbot_qa_pairs` option and can be added/removed inline in the admin (*Add New Q&A Pair*).

## 👨‍💻 Developer Reference

### File structure

```
wordpress-chatbot/
├── wordpress-chatbot.php          # Bootstrap, singleton, activation hooks
├── admin/
│   └── admin-view.php             # Tabbed settings UI
├── includes/
│   ├── class-wp-chatbot-admin.php # Menu, settings registration + sanitization
│   ├── class-wp-chatbot-public.php# Assets, widget render, AJAX handler
│   ├── class-wp-chatbot-api.php   # Gemini client (request + error handling)
│   ├── class-wp-chatbot-qa.php    # Keyword scoring & Q&A lookup
│   └── chatbot-widget.php         # Front-end widget markup
└── assets/
    ├── css/  admin.css · public.css
    └── js/   admin.js · public.js
```

### AJAX endpoint

`POST /wp-admin/admin-ajax.php` — action `wp_chatbot_query` (works for logged-in and visitors), protected by nonce `wp_chatbot_nonce`.

| Request | Response `data` |
|---------|-----------------|
| `question_id=<id>` | `{ message: string }` |
| `topic=<slug>` | `{ type: "qa_list", questions: [{ id, question }] }` |
| `message=<text>` | `{ message: string }` **or** `{ type: "qa_list", questions: [...] }` |

### Hooks & globals

| Type | Name |
|------|------|
| Constant | `WP_CHATBOT_VERSION`, `WP_CHATBOT_PATH`, `WP_CHATBOT_URL`, `WP_CHATBOT_INC`, `WP_CHATBOT_ADMIN`, `WP_CHATBOT_ASSETS` |
| Options | `wp_chatbot_settings`, `wp_chatbot_qa_pairs` |
| AJAX | `wp_ajax_wp_chatbot_query` / `wp_ajax_nopriv_wp_chatbot_query` |
| Localized JS | `wpChatbotData` (`ajax_url`, `nonce`, `settings`) |

## 🔐 Security notes

- Every AJAX request verifies `wp_chatbot_nonce`.
- All stored input is sanitized on save (`sanitize_settings`, `sanitize_qa_pairs`); all output is escaped in views.
- The Gemini API key never leaves the server except in the API request itself.
- Uploaded documents live in a directory whose `.htaccess` denies **all** web access to `*.pdf`.

## ❓ FAQ

**The bot says "AI service is not configured".**
Add your Gemini API key under **Chatbot → Gemini AI**. Get a free key at [Google AI Studio](https://aistudio.google.com/app/apikey).

**I get an authentication error from the AI.**
The key is invalid or lacks access to the Generative Language API. The plugin returns a friendly message and logs the HTTP code (`401/403`) to `debug.log`.

**The bot refuses some questions.**
That's Google's safety filter (`promptFeedback.blockReason`). The widget replies with a policy message. Adjust your system prompt to reduce false positives.

**Can I use it without an API key?**
Yes — switch the mode to **Manual** and the bot will only use your knowledge base.

**Does the widget slow down my pages?**
No. Assets are enqueued only on the front end, minified-friendly vanilla JS, and the chat window is rendered lazily in the footer.

## 📝 Changelog

### 1.0.0
- Initial release: hybrid/ai/manual modes, Gemini 1.5 Flash integration, keyword-scored knowledge base, WhatsApp fallback, fully customizable widget, secure PDF document directory.

## 📄 License

Released under the **GPL-2.0-or-later** license, the same license as WordPress.

## 👤 Author

**Esteban Selvaggi** — [github.com/selvaggiesteban](https://github.com/selvaggiesteban)

Bug reports and feature requests are welcome via [GitHub Issues](https://github.com/selvaggiesteban/WordPress_Chatbot/issues).
