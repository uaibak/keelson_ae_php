# Keelson.ae

A PHP-based web application for **Keelson.ae** — a structured, MVC-style project with a clean separation of application logic, configuration, database management, and public-facing assets.

---

## 📁 Project Structure

```
keelson_ae_php/
├── app/              # Core application logic (controllers, models, helpers)
├── config/           # Configuration files (database, environment settings)
├── database/         # Database migrations and seed files
├── public_html/      # Web root – entry point, assets (CSS, JS, images)
└── DEPLOYMENT.md     # Deployment instructions
```

---

## 🛠 Tech Stack

| Layer         | Technology         |
|---------------|--------------------|
| Backend       | PHP (77%)          |
| Styling       | CSS (15.7%)        |
| Interactivity | JavaScript (7.2%)  |
| Database      | MySQL              |

---

## ⚙️ Requirements

- PHP >= 7.4
- MySQL or compatible database
- A web server (Apache / Nginx) with `public_html` as the document root
- Composer (if dependencies are managed via `composer.json`)

---

## 🚀 Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/uaibak/keelson_ae_php.git
   cd keelson_ae_php
   ```

2. **Install dependencies** *(if applicable)*
   ```bash
   composer install
   ```

3. **Configure the application**

   Copy or edit the config files in the `config/` directory:
   ```bash
   cp config/config.example.php config/config.php
   ```
   Fill in your database credentials and any other environment-specific settings.

4. **Set up the database**

   Import or run the migration files found in `database/`:
   ```bash
   mysql -u your_user -p your_database < database/schema.sql
   ```

5. **Set document root**

   Point your web server's document root to the `public_html/` directory.

6. **Set permissions** *(if needed)*
   ```bash
   chmod -R 755 public_html/
   ```

---

## 🔧 Configuration

All configuration is managed inside the `config/` directory. Key settings include:

- **Database** – host, name, username, password
- **Environment** – development / production toggle

---

## 📦 Deployment

Refer to [DEPLOYMENT.md](./DEPLOYMENT.md) for full deployment instructions including server setup, environment variables, and production considerations.

---

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch: `git checkout -b feature/my-feature`
3. Commit your changes: `git commit -m 'Add my feature'`
4. Push to the branch: `git push origin feature/my-feature`
5. Open a Pull Request

---

## 📄 License

This project is currently unlicensed. Add a `LICENSE` file to define usage terms.

---

## 📬 Contact

Maintainer: [@uaibak](https://github.com/uaibak)  
Website: [keelson.ae](https://keelson.ae)
