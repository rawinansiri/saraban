FROM php:8.0-apache

# ติดตั้ง Extension ที่จำเป็นสำหรับเชื่อมต่อ MySQL
RUN docker-php-ext-install pdo pdo_mysql

# เปิดใช้งาน mod_rewrite (เพื่อให้ .htaccess ทำงานได้)
RUN a2enmod rewrite

# ตั้งค่า Document Root ให้ชี้ไปที่โฟลเดอร์ public
ENV APACHE_DOCUMENT_ROOT /var/www/html/public

# แก้ไขไฟล์ Config ของ Apache ให้ใช้ Document Root ใหม่
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf