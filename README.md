# Software Engineer Portfolio Template

This is a modern, responsive portfolio template for Software Engineers, built with PHP. It allows you to easily showcase your skills, experience, projects, and contact information by editing a single configuration file.

## Features

- **Dynamic Content**: All content is managed via a simple PHP configuration file.
- **Responsive Design**: Looks great on desktop, tablet, and mobile.
- **Contact Form**: Includes a functional contact form (simulated email sending).
- **Clean Structure**: Separates logic, templates, and configuration.

## Project Structure

```
/
├── config/
│   └── data.php       # Edit this file to customize your portfolio
├── public/            # Web root
│   ├── css/
│   ├── fonts/
│   ├── images/
│   ├── js/
│   └── index.php      # Entry point
├── src/               # Application logic (if expanded)
├── templates/         # HTML templates
│   └── home.php
└── README.md
```

## Getting Started

### Prerequisites

- PHP 7.4 or higher installed on your machine.

### Installation

1.  Clone the repository:
    ```bash
    git clone https://github.com/yourusername/portfolio-template.git
    cd portfolio-template
    ```

2.  Run the built-in PHP server:
    ```bash
    php -S localhost:8000 -t public
    ```

3.  Open your browser and visit `http://localhost:8000`.

## Customization

To personalize the portfolio, open `config/data.php` in your text editor. You will see an array of data. Simply update the values to match your own profile.

Example:

```php
return [
    'name' => 'Your Name',
    'role' => 'Your Job Title',
    // ...
    'skills' => [
        ['name' => 'PHP', 'percentage' => '90'],
        ['name' => 'JavaScript', 'percentage' => '85'],
    ],
    // ...
];
```

## Deployment

To deploy this site, simply upload the entire project to your web server. Ensure that the web server (Apache/Nginx) is configured to serve the `public/` directory as the document root.

If you are on a shared host where you cannot change the document root easily, you can move the contents of `public/` to the root directory and update the `require` paths in `index.php` accordingly.

## License

This project is open source and available under the [MIT License](LICENSE).
