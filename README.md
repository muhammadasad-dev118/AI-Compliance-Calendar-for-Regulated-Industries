<!-- 
  Animated SaaS README 
  You can replace the placeholder URLs with actual path to GIFs when you record your app.
-->

<p align="center">
  <img src="https://raw.githubusercontent.com/Tarikul-Islam-Anik/Animated-Fluent-Emojis/master/Emojis/Travel%20and%20places/Articulated%20Lorry.png" alt="Truck" width="100" />
</p>

<p align="center">
  <a href="#">
    <img src="https://readme-typing-svg.demolab.com?font=Fira+Code&weight=600&size=30&pause=1000&color=2563EB&center=true&vCenter=true&width=800&lines=AI+Compliance+Calendar+for+Regulated+Industries;Automate+Your+Fleet+Compliance;Built+for+Transport+%26+Logistics;Never+Miss+an+Expiry+Date+Again!" alt="Typing SVG" />
  </a>
</p>

---

<p align="center">
  <a href="#features">
    <img src="https://img.shields.io/badge/Status-Beta%20Release-brightgreen?style=for-the-badge&logo=appveyor" alt="Status" />
  </a>
  <a href="#">
    <img src="https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel" />
  </a>
  <a href="#">
    <img src="https://img.shields.io/badge/Filament-3.x-F9A000?style=for-the-badge&logo=laravel&logoColor=white" alt="Filament" />
  </a>
  <a href="#">
    <img src="https://img.shields.io/badge/Cashier-Billing-6772E5?style=for-the-badge&logo=stripe&logoColor=white" alt="Stripe" />
  </a>
  <a href="#">
    <img src="https://img.shields.io/badge/Database-MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
  </a>
</p>

## 🚀 Welcome to Truck Compliance SaaS

**AI Compliance Calendar** is a premium Multi-Tenant SaaS platform exclusively designed to modernize fleet and driver compliance. Utilizing artificial intelligence alongside an automated tracking engine, this platform guarantees that you never face regulatory fines or miss an expiration date again.

---

<p align="center">
  <img src="https://capsule-render.vercel.app/api?type=waving&color=gradient&height=100&section=header&text=⚙️%20Core%20Features&fontSize=30" />
</p>

### ✨ **What makes it unique?**

<details open>
  <summary><b>🤖 AI-Powered Document Analysis</b></summary>
  <br/>
  <blockquote><p>Upload a driver's license, insurance policy, or DOT record, and our AI automatically extracts dates, classes, and missing forms directly into the system. Say goodbye to manual entry.</p></blockquote>
</details>

<details>
  <summary><b>🏢 Multi-Tenancy Engine</b></summary>
  <br/>
  <blockquote><p>Built perfectly for large fleets managing multiple divisions, or for SaaS deployment to separate distinct companies. Each company has their own dedicated dashboard, metrics, and billing logic.</p></blockquote>
</details>

<details>
  <summary><b>🔔 Automated Expiry Alerts (Email, SMS, WhatsApp)</b></summary>
  <br/>
  <blockquote><p>Receive proactive notifications 30, 15, and 0 days prior to any item's expiry. Stop reacting to expired forms and let the system seamlessly update the involved parties.</p></blockquote>
</details>

<details>
  <summary><b>💳 Stripe Billing Portal</b></summary>
  <br/>
  <blockquote><p>Fully compliant recurring billing flows allowing your customers (tenants) to subscribe to Starter, Pro, and Enterprise tiers. Easily gate functionalities (like AI Extraction) based on the user's tier.</p></blockquote>
</details>

<details>
  <summary><b>📈 Premium Glassmorphism UI</b></summary>
  <br/>
  <blockquote><p>A masterclass in SaaS aesthetics. From the dark-themed high-converting landing page to the customized, responsive Filament Dashboard designed with rich micro-animations and typography.</p></blockquote>
</details>


## 🛠 Tech Stack

<div align="center">
  <img src="https://github-readme-tech-stack.vercel.app/api/cards?title=&lineCount=2&line1=laravel,laravel,f05340;livewire,livewire,fb70a9;tailwindcss,Tailwind,06b6d4&line2=mysql,mysql,00758F;stripe,Stripe,008CDD;openai,OpenAI,412991" alt="Tech Stack Cards" />
</div>

## 📦 Installation & Setup

Want to run this masterpiece locally? Follow these steps:

```bash
# 1. Clone the repository
git clone https://github.com/your-repo/ai-compliance-saas.git
cd ai-compliance-saas

# 2. Install PHP and NPM dependencies
composer install
npm install && npm run build

# 3. Environment Configuration
cp .env.example .env
php artisan key:generate

# 4. Fill in your .env credentials
# (Database, Stripe keys, OpenAI keys, Mailer config)

# 5. Run Migrations & Seed the Database
php artisan migrate:fresh --seed

# 6. Start the development server
php artisan serve
```

## 🎥 Quick Look (Animations)

> **Placeholder Note:** Replace the src URL below with actual GIF screen recordings of your App.

**1. Onboarding & Multi-Tenant Setup**
<p align="center">
  <img src="https://media.giphy.com/media/26tn33aiTi1jIGsD6/giphy.gif" alt="App Flow Animation Placeholder" width="600" style="border-radius: 10px;" />
</p>

**2. AI Document Extraction Magic**
<p align="center">
  <img src="https://media.giphy.com/media/xT9IgzUuC5Fs6ZnVNC/giphy.gif" alt="AI Upload Animation Placeholder" width="600" style="border-radius: 10px; "/>
</p>

## 📂 Project Structure Highlights

- `app/Filament/Central` - Super Admin Panels (Manage your SaaS Customers).
- `app/Filament/Tenant` - User Facing Panels (Tenants managing trucks & drivers).
- `app/Services/AI/` - OpenAI Document Parsing logic.
- `app/Notifications/` - Expiry & Payment Failure Emails via Jobs and Queues.
- `resources/views/landing/` - Custom beautiful Dark Mode landing page UI.

## 🤝 Roadmap / To-Do

- [x] Integrate System-Wide Polices for Filament.
- [x] Fix `admin/new` Route Multi-tenancy 404 Errors.
- [ ] Incorporate WhatsApp API via Vonage/Twilio.
- [ ] Add Custom High-Converting Pricing UI to Billing Portal.
- [ ] Deep Integration of PDF generation for offline reports.

---
<p align="center">
  Crafted with ❤️ for Regulated Industries by <a href="#">Your Name/Company</a>.
</p>

<p align="center">
  <img src="https://capsule-render.vercel.app/api?type=waving&color=gradient&height=100&section=footer" />
</p>
