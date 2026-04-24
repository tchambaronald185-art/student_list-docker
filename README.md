# 🐳 Student List - Mini Projet Docker
## CCNTechnologies

## 📋 Description
Application simple pour lister les étudiants avec :
- 🐍 Une API REST Flask (Python)
- 🌐 Un site Web PHP Apache

## 📁 Structure du projet

## 🚀 Étapes réalisées

### 1️⃣ Construction de l'image API
```bash
docker build -t student_api .
```

### 2️⃣ Test de l'API
```bash
docker run -d --name api_test -p 5000:5000 \
-v ./simple_api/student_age.json:/data/student_age.json \
student_api

curl -u toto:python -X GET \
http://localhost:5000/ccntechnologies/api/v1.0/get_student_ages
```

### 3️⃣ Lancement avec docker-compose
```bash
docker-compose up -d
```

### 4️⃣ Registre privé Docker
```bash
docker-compose -f docker-compose-registry.yml up -d
docker tag student_api localhost:5001/student_api:1.0
docker push localhost:5001/student_api:1.0
```

## 📸 Captures d'écran

### API qui fonctionne
![API Test](screenshots/api_test.png)

### Site Web
![Site Web](screenshots/website.png)

### Registre Privé
![Registre](screenshots/registry.png)