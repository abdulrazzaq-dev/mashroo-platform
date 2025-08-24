-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS modern_templates CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE modern_templates;

-- جدول المستخدمين
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- جدول المشاريع
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    features JSON,
    image VARCHAR(255),
    technologies JSON,
    setup_time VARCHAR(50),
    support_period VARCHAR(100),
    includes JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول المشاريع المخصصة
CREATE TABLE IF NOT EXISTS custom_projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    project_title VARCHAR(255) NOT NULL,  
    project_type VARCHAR(50) NOT NULL,     
    description TEXT NOT NULL,             
    budget DECIMAL(10, 2) NOT NULL,        
    timeline VARCHAR(50) NOT NULL,         
    other VARCHAR(255),                     
    status VARCHAR(20) DEFAULT 'pending',
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- جدول رسائل الاتصال
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول الطلبات
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    project_id INT,
    status VARCHAR(50) DEFAULT 'pending',
    total_price DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (project_id) REFERENCES projects(id)
);

-- إضافة بيانات تجريبية لجدول المشاريع
INSERT INTO projects (name, category, price, description, features, image, technologies, setup_time, support_period, includes) VALUES
('متجر إلكتروني متكامل', 'متاجر إلكترونية', 1500.00, 'متجر إلكتروني احترافي مع نظام إدارة كامل', 
'["نظام إدارة المنتجات", "نظام الدفع الإلكتروني", "نظام إدارة الطلبات", "لوحة تحكم متكاملة"]',
'store-template.jpg', 
'["PHP", "MySQL", "JavaScript", "Bootstrap"]',
'3-5 أيام',
'6 أشهر',
'["تركيب كامل", "دليل المستخدم", "دعم فني"]'),

('نظام إدارة المدارس', 'أنظمة إدارية', 2000.00, 'نظام شامل لإدارة المدارس والمؤسسات التعليمية',
'["إدارة الطلاب", "إدارة المعلمين", "نظام الحضور", "نظام الدرجات"]',
'school-system.jpg',
'["Laravel", "Vue.js", "MySQL", "Bootstrap"]',
'5-7 أيام',
'12 شهر',
'["تركيب كامل", "تدريب", "دعم فني", "تحديثات مجانية"]'),

('موقع شخصي احترافي', 'مواقع شخصية', 800.00, 'موقع شخصي احترافي لعرض السيرة الذاتية والأعمال',
'["معرض أعمال", "نموذج تواصل", "مدونة شخصية", "سيرة ذاتية"]',
'portfolio-template.jpg',
'["HTML5", "CSS3", "JavaScript", "jQuery"]',
'2-3 أيام',
'3 أشهر',
'["تركيب المحتوى", "دعم فني", "تصميم متجاوب"]');

-- تحديث بيانات المشاريع مع الصور الصحيحة
UPDATE projects SET image = '1737316845_pp.png' WHERE name = 'متجر إلكتروني متكامل';
UPDATE projects SET image = '1738182401_sss.png' WHERE name = 'نظام إدارة المدارس';
UPDATE projects SET image = '1738285835_istockphoto-1366428092-1024x1024.jpg' WHERE name = 'موقع شخصي احترافي';
