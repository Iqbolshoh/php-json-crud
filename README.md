# 🗂️ PHP JSON CRUD

![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=flat-square&logo=php&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![Storage](https://img.shields.io/badge/storage-JSON_file-lightgrey?style=flat-square)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

> 👥 A tiny user manager that keeps its data in a JSON file: add, list, edit and delete users on one page. Plain PHP endpoints, vanilla JavaScript with `fetch`, no database, no framework, no build step.

The page (`index.html`, Uzbek UI) talks to four small PHP endpoints in `backend/user/`. Every user has an `id`, a `name` and an `age`, and all of them are stored in `backend/data/users.json`.

![Users page](./screenshots/home.webp)

## 📑 Table of Contents

- [✨ Features](#-features)
- [📸 Screenshots](#-screenshots)
- [🧭 How to Use](#-how-to-use)
- [🚀 Getting Started](#-getting-started)
- [🔌 API](#-api)
- [🗂 Structure](#-structure)
- [🛠 Tech Stack](#-tech-stack)
- [🤝 Contributing](#-contributing)
- [📄 License](#-license)
- [📬 Connect with Me](#-connect-with-me)

## ✨ Features

- ➕ **Add users** with a name and an age; the list refreshes right away.
- 📋 **User list** loaded from `backend/user/get.php`, with edit and delete buttons on every row.
- ✏️ **Edit in a modal** that is pre-filled with the current values; it closes with ✕, Esc or a click outside.
- 🗑️ **Delete** after a browser confirmation.
- 📭 **Empty state** when there are no users, and an error state when the list cannot be loaded.
- 🧪 **Validation on both sides** — the name is required (trimmed, up to 100 characters) and the age is a whole number from 0 to 120; the browser checks the form first and the server answers bad requests with a 4xx status and `{"success": false, "message": "..."}`.
- 🛡️ **Safe output** — names are escaped before they are shown, so text like `<img onerror=...>` is displayed, not run.
- 🔒 **Locked writes** — every change is a read-modify-write under one exclusive file lock, and the file always stays a JSON list.
- 💾 **JSON file storage** — no database to set up.
- 📱 **Responsive** — the two cards stack on screens up to 768 px wide.

## 📸 Screenshots

### 🖥️ Desktop

| User list | Empty list |
| :---: | :---: |
| ![User list](./screenshots/home.webp) | ![Empty list](./screenshots/empty.webp) |
| **New user filled in** | **User added** |
| ![Add form](./screenshots/add-filled.webp) | ![User added](./screenshots/added.webp) |
| **Edit modal** | **User updated** |
| ![Edit modal](./screenshots/edit-modal.webp) | ![User updated](./screenshots/updated.webp) |
| **HTML in a name is shown as text** | |
| ![Escaped name](./screenshots/xss-escaped.webp) | |

### 📱 Mobile

| User list | Edit modal | Empty list |
| :---: | :---: | :---: |
| <img src="./screenshots/mobile-home.webp" alt="Mobile user list" width="240"> | <img src="./screenshots/mobile-edit-modal.webp" alt="Mobile edit modal" width="240"> | <img src="./screenshots/mobile-empty.webp" alt="Mobile empty list" width="240"> |

## 🧭 How to Use

1. 🌐 Open the home page.
2. ✍️ Type a name (**Ism**) and an age (**Yoş**) and press **Qöşiş** (Add).
3. ✏️ Press the blue pencil button on a row, change the values and press **Saqlaş** (Save).
4. 🗑️ Press the red trash button and confirm to delete a user.

> ⚠️ There is no login: anyone who can open the page can change the data. Run it locally or put it behind authentication before you publish it.

## 🚀 Getting Started

### Requirements

- PHP **7.4+** (only the default `json` extension)
- An internet connection for the Font Awesome CDN (icons)

### 1️⃣ Clone the repository

```bash
git clone https://github.com/Iqbolshoh/php-json-crud.git
cd php-json-crud
```

### 2️⃣ Run it

```bash
php -S localhost:8000
```

Open <http://localhost:8000>.

On Apache or Nginx, copy the folder into your web root. The web server user needs write access to `backend/data/users.json`.

## 🔌 API

All endpoints live in `backend/user/` and return JSON. The write endpoints accept only `POST` with a JSON request body.

| Endpoint | Method | Body | Does |
| --- | --- | --- | --- |
| `get.php` | GET | — | Returns every user as a JSON list |
| `add.php` | POST | `{name, age}` | Adds a user; the server assigns the next free id (`201`) |
| `update.php` | POST | `{id, name, age}` | Changes the name and age of the user with that id (`404` if there is none) |
| `delete.php` | POST | `{id}` | Deletes the user with that id (`404` if there is none) |

Write endpoints answer `{"success": true|false, "message": "..."}`; `add.php` and `update.php` also return the saved `data`. Errors use `400` (bad JSON), `405` (wrong method), `404` (unknown id) and `422` (invalid fields).

## 🗂 Structure

```
php-json-crud/
├── index.html            # The whole UI: add form, user list, edit modal and the fetch calls
├── css/
│   └── style.css         # Styles (cards, list, modal, 768 px breakpoint)
├── backend/
│   ├── lib.php           # Shared helpers: JSON responses, validation, locked file access
│   ├── user/
│   │   ├── get.php       # List users
│   │   ├── add.php       # Add a user
│   │   ├── update.php    # Update a user
│   │   └── delete.php    # Delete a user
│   └── data/
│       └── users.json    # The data: id, name, age
└── screenshots/          # Images used in this README
```

## 🛠 Tech Stack

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![Font Awesome](https://img.shields.io/badge/Font_Awesome-528DD7?style=for-the-badge&logo=fontawesome&logoColor=white)

- **Backend:** plain PHP endpoints reading and writing one JSON file
- **Frontend:** HTML, CSS and vanilla JavaScript with `fetch`, Font Awesome icons

## 🤝 Contributing

Contributions are welcome! A few ideas:

- 🔐 a login before anyone can change the data;
- 🔎 search and sorting for the list;
- ➕ more fields (email, phone) with validation;
- 🧪 a few automated tests for the endpoints.

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`.
3. Commit your changes: `git commit -m "Add my idea"`.
4. Push the branch and open a pull request.

## 📄 License

This project is open source under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and talking about tech, business and creative ideas. You can reach me on any of these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
