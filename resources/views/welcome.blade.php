<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Health Care System</title>
        <style>
            body {
                margin: 0;
                padding: 0;
                height: 100vh;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                font-family: Arial, sans-serif;
                font-size: 2rem;
                font-weight: bold;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
            }

            h1 {
                margin-bottom: 2rem;
                text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            }

            .btn {
                display: inline-block;
                padding: 15px 30px;
                font-size: 1.2rem;
                font-weight: 600;
                text-decoration: none;
                color: white;
                background: linear-gradient(45deg, #007bff, #0056b3);
                border: none;
                border-radius: 50px;
                box-shadow: 0 4px 15px rgba(0, 123, 255, 0.4);
                transition: all 0.3s ease;
                cursor: pointer;
                position: relative;
                overflow: hidden;
            }

            .btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(0, 123, 255, 0.6);
                background: linear-gradient(45deg, #0056b3, #004085);
            }

            .btn:active {
                transform: translateY(0);
                box-shadow: 0 4px 15px rgba(0, 123, 255, 0.4);
            }

            .btn::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
                transition: left 0.5s;
            }

            .btn:hover::before {
                left: 100%;
            }
        </style>
    </head>
    <body>
        <h1>Health Care System</h1>
        <a class="btn" href="/api/documentation">API Documentation</a>
    </body>
</html>
