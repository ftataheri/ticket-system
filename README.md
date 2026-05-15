# سیستم مدیریت تیکت

# معرفی پروژه

این پروژه یک سیستم مدیریت تیکت بر پایه Laravel  و Vue.js است که با هدف شبیه سازی فرآیند واقعی ثبت نام ، بررسی و تایید درخواست ها ، طراحی و پیاده سازی شده است . 
در این سیستم کاربران پس از احرازهویت می توانند تیکت های خود را همراه با فایل ضمیمه ثبت کنند و تیکت ها پس از ایجاد وارد فرآیند بررسی چند مرحله ای توسط مدیران سیستم می شوند. 
در این پروژه برای پیاده سازی بخش Backend از Laravel استفاده شده و ارتباطات به صورت RESTful API طراحی شده اند. در سمت Frontend نیز از Vue.js در کنار Blade استفاده شده تا بدون نیاز به Refresh شدن صفحه ، اطلاعات تیکت ها ، وضعیت ها و نوتیفیکیشن ها به صورت داینامیک مدیریت شوند.
همچنین برای طراحی رابط کاربری مدرن و Responsive از TailwindCSS استفاده شده است. 
فرآیند بررسی تیکت ها به صورت دو سطحی طراحی شده است ، به این صورت که ابتدا تیکت توسط ادمین سطح اول بررسی و تایید می شود و سپس برای ادمین سطح دوم ارسال خواهد شد. پس از تایید نهایی ، اطلاعات تیکت از طریق Laravel Queue به یک Fake Webservice ارسال می شود تا رفتار سیستم های واقعی و پردازش های Background شبیه سازی شود. علاوه بر این ، برای مدیریت خطاهای احتمالی در ارسال اطلاعات ، مکانیزم Retry و Logging نیز در پروژه پیاده سازی شده است. 
در بخش رابط کاربری تلاش شده تجربه کاربری بهبود پیدا کند، به همین دلیل ثبت تیکت از طریق Modal انجام می شود. وضعیت هر عملیات از طریق Notification های موفق یا خطا نمایش داده می شود و داشبورد کاربران و مدیران به صورت کارت بندی شده و داینامیک طراحی شده است.
همچنین اعتبارسنجی فایل های ضمیمه به گونه ای انجام شده است که فقط فایل های PDF و تصاویر قابل آپلود باشند و ارسال فایل ضمیمه برای ثبت تیکت اجباری باشد. 

# روند کاری سیستم

User creates ticket
↓
Pending
↓
Admin Level 1 Approval
↓
Admin Level 2 Approval
↓
Queue Job
↓
Fake Webservice

# تکنولوژی‌های استفاده‌شده

- Laravel 12
- Vue.js 3
- TailwindCSS
- Axios
- Laravel Sanctum
- MySQL
- Laravel Queue
- Blade Template Engine

# صفحات پروژه

## ورود کاربران 

برای احراز هویت کاربران از Laravel Sanctum استفاده شده است . کاربران پس از ورود موفق ، توکن دریافت کرده و تمامی درخواست های بعدی با استفاده از Bearer Token انجام می شود. رابط کاربری صفحه لاگین به صورت ریسپانسیو طراحی شده و تلاش شده ساختار ساده و کاربرپسند داشته باشد.

![Login Page](public/screenshots/login.png)
![Login Page](public/screenshots/postman-login.png)

## ثبت نام کاربران 

کاربران جدید می توانند از طریق صفحه Register حساب کاربری ایجاد کنند. پس از ثبت نام موفق ، اطلاعات کاربر داخل سیستم ذخیره شده و امکان ورود به پنل تیکتینگ فراهم می شود.

![Login Page](public/screenshots/register.png)
![Login Page](public/screenshots/postman-register.png)
 
 
## داشبورد کاربران

پس از ورود ، کاربران وارد داشبورد اختصاصی خود می شوند. در این بخش امکان مشاهده لیست تیکت ها، وضعیت هر تیکت و همچنین ثبت تیکت جدید فراهم است. 
 
![Login Page](public/screenshots/ticket-list.png)

## ثبت تیکت جدید
برای جلوگیری از شلوغ شدن داشبورد و ایجاد تجربه کاربری بهتر ، فرم ثبت تیکت داخل Modal پیاده سازی شده است که کاربران می توانند عنوان ، توضیحات و فایل ضمیمه را بودن ترک صفحه ثبت کنند.

![Login Page](public/screenshots/create-ticket.png)
![Login Page](public/screenshots/postman-create-ticket.png)

# مدیریت وضعیت تیکت ها

برای مدیریت وضعیت تیکت‌ها از State Pattern استفاده شده است.

وضعیت ها شامل:

- Pending
- Approved
- Rejected

# پنل مدیران 
سیستم مدیریت تیکت های به صورت چند مرحله ای طراحی شده است. 


## Admin level 1
ادمین سطح اول فقط تیکت های pending را مشاهده و بررسی می کند. 

![Login Page](public/screenshots/admin%20level%201.png)
 
## Admin level 2
ادمین سطح دوم فقط تیکت های تایید شده توسط admin level 1 را مشاهده می کند و پس از تایید نهایی ، تیکت به Queue ارسال می شود.
![Login Page](public/screenshots/admin%20level%202.png)
 
# Fake Webservice  و Queue 
پس از تایید نهایی تیکت ، یک Queue Job اجرا شده و اطلاعات به Fake Webservice ارسال می شود. در صورت بروز خطا ، مکانیزم Retry فعال شده و تمامی رخداد ها داخل Log ثبت می شوند.

![Login Page](public/screenshots/log.png)

# API Endpoints

## Authentication

POST /api/register
POST /api/login
POST /api/logout

## Tickets

GET /api/tickets
POST /api/tickets
PATCH /api/tickets/{id}/approve
PATCH /api/tickets/{id}/reject

# راه‌اندازی پروژه

## Clone Project

git clone https://github.com/ftataheri/ticket-system.git

## Install Backend Dependencies

composer install

## Install Frontend Dependencies

npm install

## Environment Setup

cp .env.example .env

## Generate Application Key

php artisan key:generate

## Run Migrations

php artisan migrate

## Run Vite

npm run dev

## Run Development Server

php artisan serve

# نویسنده

Fatemeh Taheri

GitHub:
https://github.com/ftataheri

 
