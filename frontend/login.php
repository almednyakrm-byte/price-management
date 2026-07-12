<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom, #2b6cb0 0%, #2b6cb0 100%);
            background-size: 100% 300px;
            background-position: 0% 100%;
            -webkit-transition: background-position 1s linear;
            transition: background-position 1s linear;
        }
        
        .glassmorphic {
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1)),
                        linear-gradient(0deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1));
            background-blend-mode: overlay;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 0 1rem rgba(0, 0, 0, 0.2);
        }
        
        .glassmorphic::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1)),
                        linear-gradient(0deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1));
            background-blend-mode: overlay;
            border-radius: 1rem;
            filter: blur(10px);
        }
        
        .glassmorphic::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1)),
                        linear-gradient(0deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1));
            background-blend-mode: overlay;
            border-radius: 1rem;
            filter: blur(10px);
            z-index: -1;
        }
        
        .glassmorphic form {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }
        
        .glassmorphic form input {
            padding: 0.5rem;
            border: none;
            border-radius: 0.5rem;
            background-color: #f0f0f0;
            width: 100%;
        }
        
        .glassmorphic form input:focus {
            outline: none;
            box-shadow: 0 0 1rem rgba(0, 0, 0, 0.2);
        }
        
        .glassmorphic form button[type="submit"] {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 0.5rem;
            background-color: #2b6cb0;
            color: #fff;
            cursor: pointer;
        }
        
        .glassmorphic form button[type="submit"]:hover {
            background-color: #2b6cb0;
        }
        
        .glassmorphic form button[type="submit"]:active {
            background-color: #2b6cb0;
        }
        
        .glassmorphic form button[type="submit"]:focus {
            outline: none;
            box-shadow: 0 0 1rem rgba(0, 0, 0, 0.2);
        }
        
        .glassmorphic form button[type="submit"]:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .glassmorphic form button[type="submit"]:disabled:hover {
            background-color: #2b6cb0;
        }
        
        .glassmorphic form button[type="submit"]:disabled:active {
            background-color: #2b6cb0;
        }
        
        .glassmorphic form button[type="submit"]:disabled:focus {
            outline: none;
            box-shadow: 0 0 1rem rgba(0, 0, 0, 0.2);
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:hover {
            background-color: #2b6cb0;
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:active {
            background-color: #2b6cb0;
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:focus {
            outline: none;
            box-shadow: 0 0 1rem rgba(0, 0, 0, 0.2);
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:disabled:hover {
            background-color: #2b6cb0;
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:disabled:active {
            background-color: #2b6cb0;
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:disabled:focus {
            outline: none;
            box-shadow: 0 0 1rem rgba(0, 0, 0, 0.2);
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:disabled:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:disabled:disabled:hover {
            background-color: #2b6cb0;
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:disabled:disabled:active {
            background-color: #2b6cb0;
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:disabled:disabled:focus {
            outline: none;
            box-shadow: 0 0 1rem rgba(0, 0, 0, 0.2);
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:disabled:disabled:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:disabled:disabled:disabled:hover {
            background-color: #2b6cb0;
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:disabled:disabled:disabled:active {
            background-color: #2b6cb0;
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:disabled:disabled:disabled:focus {
            outline: none;
            box-shadow: 0 0 1rem rgba(0, 0, 0, 0.2);
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:disabled:disabled:disabled:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:disabled:disabled:disabled:disabled:hover {
            background-color: #2b6cb0;
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:disabled:disabled:disabled:disabled:active {
            background-color: #2b6cb0;
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:disabled:disabled:disabled:disabled:focus {
            outline: none;
            box-shadow: 0 0 1rem rgba(0, 0, 0, 0.2);
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:disabled:disabled:disabled:disabled:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:disabled:disabled:disabled:disabled:disabled:hover {
            background-color: #2b6cb0;
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:disabled:disabled:disabled:disabled:disabled:active {
            background-color: #2b6cb0;
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:disabled:disabled:disabled:disabled:disabled:focus {
            outline: none;
            box-shadow: 0 0 1rem rgba(0, 0, 0, 0.2);
        }
        
        .glassmorphic form button[type="submit"]:disabled:disabled:disabled:disabled:disabled:disabled:disabled:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .glassmorphic form button[type="submit"]: