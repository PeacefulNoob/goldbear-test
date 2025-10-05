## GoldBear App

### **Install dependencies**
composer install
npm install
### **Add .env**
Copy .env.example and rename it to .env
### **Generate key**
php artisan key:generate
### **Database**
Add database conf in .env
php artisan migrate
### **Run**
Run in two terminals
npm run dev
php artisan serve