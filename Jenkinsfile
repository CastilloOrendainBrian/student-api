pipeline {
    agent {
        label 'docker-agent'
    }

    environment {
        COMPOSE_FILE = 'docker-compose.yml'
    }

    stages {
        stage('Prepare environment') {
            steps {
                withCredentials([
                    file(credentialsId: 'LARAVEL_BACKEND_ENV', variable: 'SECRET_ENV')
                ]) {
                    sh '''
                        cp "$SECRET_ENV" .env
                    '''
                }
            }
        }

        stage('Down') {
            steps {
                sh "docker compose -f $COMPOSE_FILE down"
            }
        }

        stage('Build') {
            steps {
                sh "docker compose -f $COMPOSE_FILE build --no-cache"
            }
        }

        stage('Deploy') {
            steps {
                sh "docker compose -f $COMPOSE_FILE up -d"
            }
        }

        stage('Composer & Dependencies') {
            steps {
                sh '''
                    docker compose -f $COMPOSE_FILE exec -T laravel-last-app composer install --no-dev --optimize-autoloader --no-interaction
                '''
            }
        }

        stage('Migrate & Optimize') {
            steps {
                sh '''
                    docker compose -f $COMPOSE_FILE exec -T laravel-last-app php artisan key:generate --force
                    docker compose -f $COMPOSE_FILE exec -T laravel-last-app php artisan storage:link --no-interaction || true
                    docker compose -f $COMPOSE_FILE exec -T laravel-last-app php artisan migrate --force
                    docker compose -f $COMPOSE_FILE exec -T laravel-last-app php artisan config:cache
                    docker compose -f $COMPOSE_FILE exec -T laravel-last-app php artisan route:cache
                    docker compose -f $COMPOSE_FILE exec -T laravel-last-app php artisan view:cache
                '''
            }
        }
    }

    post {
        always {
            sh 'rm -f .env'
        }
    }
}