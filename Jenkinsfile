pipeline {
  agent any
  stages {
    stage('Checkout') {
      steps {
        echo 'Checkout stage running'
        checkout scm
      }
    }
    stage('Build') {
      steps {
        echo 'Build stage running'
        sh 'docker-compose -f docker-compose.yml build --no-cache'
      }
    }
    stage('Test') {
      steps {
        echo 'Test stage running'
        // small health check; adjust as needed
        sh 'sleep 2'
      }
    }
    stage('Deploy') {
      steps {
        echo 'Deploy stage running'
        sh 'docker-compose -f docker-compose.yml up -d'
      }
    }
  }
  post {
    always {
      echo 'Pipeline finished'
    }
  }
}
