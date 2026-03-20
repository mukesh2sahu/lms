USE lms_db;

-- Insert a Demo Instructor (password is 'password123')
INSERT INTO users (name, email, password, role) VALUES 
('John Instructor', 'instructor@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'instructor'),
('Jane Student', 'student@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student');

-- Insert Demo Courses
INSERT INTO courses (instructor_id, title, description, price, is_published) VALUES 
(1, 'Mastering Advanced PHP Patterns', 'Elevate your PHP development with modern architecture techniques including Singleton, Factory, and Strategy patterns.', 49.00, TRUE),
(1, 'React Hooks In-Depth', 'Comprehensive course on React hooks including useEffect, useMemo, and creating custom hooks.', 89.00, TRUE),
(1, 'Ethical Hacking: The Complete Guide', 'Understand vulnerabilities and secure your systems against modern cyber threats.', 65.00, TRUE);

-- Insert Modules for Course 1
INSERT INTO modules (course_id, title, order_index) VALUES 
(1, 'Module 1: Introduction', 1),
(1, 'Module 2: Creational Patterns', 2);

-- Insert Lessons for Course 1
INSERT INTO lessons (module_id, title, content_type, content_data, order_index) VALUES 
(1, 'Course Introduction', 'video', 'Welcome to the course! We will start with fundamentals.', 1),
(1, 'Development Setup', 'text', 'Ensure you have PHP 8.1+ and MySQL installed locally.', 2),
(2, 'The Singleton Design Pattern', 'video', 'The singleton pattern ensures a class has only one instance...', 3),
(2, 'Factory Pattern Overview', 'text', 'Factories are used for object creation logic abstraction...', 4);
