import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/default.css', 
                'resources/css/darkmode.css', 
                'resources/css/classes_view.css',
                'resources/css/grading&score.css',
                'resources/css/grading_view.css',
                'resources/css/my_class.css',
                'resources/css/my_class_archive.css',
                'resources/css/my_grades.css',
                'resources/css/student_grade_archive.css',
                'resources/css/student_grades.css',
                'resources/css/classes.css',
                'resources/css/course.css',
                'resources/css/departments.css',
                'resources/css/students.css',
                'resources/css/user.css',
                'resources/js/app.js',
                'resources/css/program.js',
                'resources/css/curricula.css',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
