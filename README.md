# Nhat CRM - Premium 3D Immersive Command Center

Nhat CRM is a state-of-the-art, premium Enterprise CRM platform built on **Laravel 10**, **Tailwind CSS**, and modern Web3D technologies (**Spline 3D** & **Three.js**). It features a clean, high-performance light corporate aesthetic, fluid interactive animations, and responsive bento-grid layouts.

![Nhat CRM Dashboard](https://raw.githubusercontent.com/tdnhat1809/crm/main/public/docs/dashboard.png)

## ✨ Key Features

- 🖥️ **Bento Grid Dashboard:** A highly visual, responsive dashboard with key financial metrics and a live interactive Chart.js line graph for cashflow tracking.
- 🎨 **Web3D Immersive Spline Integration:** A central 3D logistics/shipping visualization panel powered by Spline 3D ("Redefining Effortless Productivity") featuring real-time mouse drag/rotate interactions.
- 📐 **3D Physics Tilt Effects:** All bento cards and analytical panels globally react to mouse hover with smooth, physical 3D tilt effects using vanilla JavaScript.
- 💼 **Module Command Center:**
  - **Finance:** Ledger sheets, quick summaries, payroll, ATM accounts list.
  - **Logistics:** Arrange scheduler, shipments tracker, customer management.
  - **Sales & Storage:** Sells invoices, retail product tracking, inventory management.
  - **HR (HCNS):** Timesheets, recruitments campaign cards, candidate tracking, facility audits.
  - **Configurations:** Salary mechanisms, type accounts & roles editor.
- ⚡ **Dynamic Side Modals:** Elegant sliding drawer forms for adding and editing data, fully integrated with AJAX, Yajra DataTables, and SweetAlert2.
- 🏗️ **Repository Pattern Architecture:** Built with clean code practices, separation of concerns, and fully decoupled database queries.

## 🚀 Quick Setup

### Prerequisites

- PHP >= 8.1
- Composer
- Node.js & NPM
- MySQL database

### Installation Steps

1. **Clone the repository:**
   ```bash
   git clone https://github.com/tdnhat1809/crm.git
   cd crm
   ```

2. **Install PHP and JS dependencies:**
   ```bash
   composer install
   npm install
   ```

3. **Configure Environment Variables:**
   Copy the template env file:
   ```bash
   cp .env.example .env
   ```
   Open `.env` and set up your database connection:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=crm_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

5. **Run Database Migrations & Seeds:**
   ```bash
   php artisan migrate --seed
   ```

6. **Compile Frontend Assets:**
   ```bash
   npm run build
   ```

7. **Start the Local Development Server:**
   ```bash
   php artisan serve
   ```
   Open `http://127.0.0.1:8000` in your browser.

## 🧪 Testing

The project has a robust suite of unit and feature tests validating authentication, profile deletion, and registration:

```bash
php artisan test
```

## 🛠️ Tech Stack

- **Backend:** Laravel 10 (PHP)
- **Frontend:** Tailwind CSS, jQuery, Vanilla CSS, JS
- **3D Engines:** Three.js & Spline 3D Runtime
- **Tables & Popups:** Yajra DataTables, SweetAlert2
- **Charts:** Chart.js
