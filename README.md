<div align="center">

# 🚀 Netify

### Modern ISP Notification Generator

Generate professional outage, maintenance, and service update announcements in seconds.

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white">
  <img src="https://img.shields.io/badge/PHP-8.5-777BB4?style=for-the-badge&logo=php&logoColor=white">
  <img src="https://img.shields.io/badge/TailwindCSS-4.x-38BDF8?style=for-the-badge&logo=tailwind-css&logoColor=white">
  <img src="https://img.shields.io/badge/JavaScript-ES6-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black">
</p>

<p align="center">

A web application that helps Internet Service Providers (ISP) create **professional customer notifications** for outages, scheduled maintenance, service updates, and issue resolutions—complete with automatically generated images and ready-to-send messages.

</p>

---

## 📷 Preview

> Replace these placeholders with your own screenshots.

| Dashboard | Outage Generator |
|------------|------------------|
| ![](docs/home.png) | ![](docs/outage.png) |

| Maintenance | Generated Notification |
|--------------|-----------------------|
| ![](docs/maintenance.png) | ![](docs/result.png) |

---

# ✨ Features

## 📢 Outage Notification

Generate customer notifications for network disruptions with:

- Affected Area
- Incident Description
- Start Time
- Estimated Resolution
- Additional Information
- Generated Announcement Image
- Ready-to-Copy Message

---

## 🔧 Scheduled Maintenance

Create professional maintenance announcements including:

- Maintenance Schedule
- Maintenance Duration
- Expected Service Impact
- Maintenance Information
- Auto-generated Image

---

## 🔄 Service Update

Provide customers with progress updates while incidents are being handled.

---

## ✅ Service Restored

Generate notifications informing customers that services have returned to normal.

---

## 🖼️ Automatic Image Generator

Create attractive announcement images suitable for:

- WhatsApp Broadcast
- Telegram
- Instagram Story
- Facebook
- Internal Operational Group
- Customer Portal

---

## 📋 One Click Copy

Instantly copy notification text for sending through:

- WhatsApp
- Telegram
- Email
- CRM
- Ticketing System

---

# 🎯 Why Netify?

Customer communication during network incidents is critical.

Many ISPs still create announcements manually, resulting in:

- inconsistent message formats
- missing important information
- slow response times
- repetitive manual work

Netify automates the entire process by generating standardized announcements that are ready to send within seconds.

---

# ⚙️ Tech Stack

| Technology | Description |
|------------|-------------|
| Laravel 13 | Backend Framework |
| PHP 8.5 | Programming Language |
| Blade | Template Engine |
| Tailwind CSS | User Interface |
| JavaScript | Client Interaction |
| HTML5 | Frontend |
| CSS3 | Styling |

---

# 🏗️ Application Workflow

```text
             Operator

                 │

                 ▼

      Fill Notification Form

                 │

                 ▼

      Generate Notification

        ┌────────┴────────┐

        ▼                 ▼

 Generate Image     Generate Text

        └────────┬────────┘

                 ▼

        Copy / Download

                 ▼

      Send to Customers
```

---

# 📂 Project Structure

```
Netify
│
├── app
├── bootstrap
├── config
├── database
├── public
├── resources
│   ├── css
│   ├── js
│   └── views
├── routes
├── storage
├── tests
├── artisan
├── composer.json
└── package.json
```

---

# 🚀 Installation

Clone repository

```bash
git clone https://github.com/ferisigitpratama/Netify.git
```

Move into project

```bash
cd Netify
```

Install PHP dependencies

```bash
composer install
```

Install Node dependencies

```bash
npm install
```

Copy environment

```bash
cp .env.example .env
```

Generate application key

```bash
php artisan key:generate
```

Configure your database inside `.env`

```env
DB_DATABASE=netify
DB_USERNAME=root
DB_PASSWORD=
```

Run migration

```bash
php artisan migrate
```

Run development server

```bash
php artisan serve
```

Compile assets

```bash
npm run dev
```

Open

```
http://127.0.0.1:8000
```

---

# 💼 Use Cases

Netify is suitable for:

- Internet Service Provider (ISP)
- NOC Team
- Helpdesk
- Customer Service
- Managed Service Provider (MSP)
- Internal IT Support
- Enterprise Network Team

---

# 🌟 Advantages

✔ Professional notification template

✔ Faster response time

✔ Standardized communication

✔ Reduce human error

✔ Improve customer experience

✔ Easy to use

✔ Responsive interface

---

# 📅 Roadmap

## Version 1.1

- [ ] Download Image
- [ ] Dark Mode
- [ ] More Templates
- [ ] Better UI

---

## Version 1.2

- [ ] Login Authentication
- [ ] Notification History
- [ ] User Roles
- [ ] Image Watermark

---

## Version 2.0

- [ ] REST API
- [ ] Multi Language
- [ ] Multi ISP Branding
- [ ] Email Integration
- [ ] WhatsApp Integration
- [ ] Telegram Bot
- [ ] Analytics Dashboard

---

# 📸 Screenshots

```
Home

Outage Notification

Maintenance Notification

Service Update

Service Restored

Generated Image

Generated Message
```

*(Replace with actual screenshots.)*

---

# 🤝 Contributing

Contributions are welcome!

If you'd like to improve this project:

1. Fork this repository
2. Create a feature branch
3. Commit your changes
4. Push to your branch
5. Open a Pull Request

---

# 📄 License

Distributed under the MIT License.

---

# 👨‍💻 Author

## Feri Pratama

**Network Engineer • NOC Leader • Full Stack Learner**

Experienced in:

- ISP Infrastructure
- Network Engineering
- Laravel
- PHP
- Linux
- MikroTik
- Cisco
- MPLS
- BGP
- OSPF
- GPON
- FTTH

GitHub

https://github.com/ferisigitpratama

---

<div align="center">

### ⭐ If this project helps you, consider giving it a Star!

Made with ❤️ using Laravel

</div>
