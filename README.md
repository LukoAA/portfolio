# Personal Portfolio Website

A personal portfolio website built with the Laravel framework to showcase my
projects, skills, and background as a computer science student and aspiring
web developer.

This project was built from scratch as a hands-on way to learn industry-standard
web development practices — including the Laravel MVC pattern, Blade templating,
form handling and validation, a Tailwind CSS build pipeline, and a clean Git
workflow documented commit by commit.

## Features

- Responsive landing page with a hero section and clear calls to action
- About page outlining my background and skills
- Projects page with data served from a controller and rendered through a Blade loop
- Contact form with server-side validation, error messages, and old-input preservation
- Consistent layout shared across all pages using Blade layout inheritance
- Styled end to end with Tailwind CSS

## Built With

- **Laravel** — PHP web application framework
- **Blade** — Laravel's templating engine
- **Tailwind CSS** — utility-first CSS framework
- **Vite** — frontend build tool for compiling assets
- **SQLite** — lightweight database (used for sessions)
- **Git & GitHub** — version control and project hosting

## What I Learned

- Structuring an application around the route → controller → view flow
- Separating data (controller) from presentation (Blade view)
- Passing data to views and looping over it with Blade directives
- Handling form submissions with the GET/POST pattern and CSRF protection
- Validating user input and giving clear feedback on errors
- Setting up and running a modern Tailwind + Vite build pipeline
- Documenting progress through a clean, milestone-based commit history

## Running Locally

To run this project on your own machine:

1. **Clone the repository**
   ```bash
   git clone https://github.com/LukoAA/portfolio.git
   cd portfolio
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install frontend dependencies**
   ```bash
   npm install
   ```

4. **Create your environment file**
   ```bash
   cp .env.example .env
   ```

5. **Generate an application key**
   ```bash
   php artisan key:generate
   ```

6. **Create the database and run migrations**
   ```bash
   php artisan migrate
   ```
   (When prompted to create the SQLite database file, choose yes.)

7. **Start the development servers**

   In one terminal, serve the application:
   ```bash
   php artisan serve
   ```

   In a second terminal, compile the styles:
   ```bash
   npm run dev
   ```

8. **Visit the site** at [http://127.0.0.1:8000](http://127.0.0.1:8000)

## Author

**Your Name**
Computer Science Student & Aspiring Web Developer

- GitHub: [@LukoAA](https://github.com/LukoAA)
- Email: your-email@example.com
