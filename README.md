# ChuckNorrys App

## Overview
ChuckNorrys App is a simple PHP application that displays a dropdown menu populated with categories. The application is designed to run in a Docker container for easy setup and deployment.

## Project Structure
```
chucknorrisapp
├── src
│   ├── index.php        # Main entry point of the PHP application
│   └── funciones.php    # Contains the function to fetch categories
├── Dockerfile           # Instructions to build the Docker image
├── docker-compose.yml   # Defines services and configurations for Docker
└── README.md            # Documentation for the project
```

## Requirements
- Docker
- Docker Compose

## Setup Instructions
1. Clone the repository to your local machine.
2. Navigate to the project directory:
   ```
   cd testapp
   ```
3. Build the Docker image:
   ```
   docker-compose build
   ```
4. Start the application:
   ```
   docker-compose up
   ```
5. Access the application in your web browser at `http://localhost:500`.

6. call at http://localhost:500/funciones.php fot get a categories from jokes

7. call at http://localhost:500/funciones.php?category=SelectedCategory for get a json joke

8. The index is a test in local

## Usage
Once the application is running, you will see a dropdown menu populated with categories. Select a category from the dropdown to interact with the application.
