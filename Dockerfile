# 1. L'ingrédient de base : Python 3.11 leger
FROM python:3.11-slim

# 2. Le mainteneur (mets ton nom ici !)
LABEL maintainer="tonnom@email.com"

# 3. Copier le code source de l'API dans le conteneur
COPY simple_api/student_age.py /student_age.py

# 4. Installer les outils necessaires
RUN apt update -y && apt install -y \
    python3-dev \
    libsasl2-dev \
    libldap2-dev \
    libssl-dev

# 5. Copier et installer les packages Python
COPY simple_api/requirements.txt /requirements.txt
RUN pip3 install -r /requirements.txt

# 6. Creer le dossier /data pour stocker les etudiants
RUN mkdir -p /data
VOLUME /data

# 7. Exposer le port 5000
EXPOSE 5000

# 8. Lancer l'API quand le conteneur demarre
CMD ["python3", "./student_age.py"]