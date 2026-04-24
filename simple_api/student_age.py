from flask import Flask, jsonify
from flask_basicauth import BasicAuth
import json
import os

app = Flask(__name__)

app.config['BASIC_AUTH_USERNAME'] = 'toto'
app.config['BASIC_AUTH_PASSWORD'] = 'python'
app.config['BASIC_AUTH_FORCE'] = False

basic_auth = BasicAuth(app)

STUDENT_FILE = '/data/student_age.json'

@app.route('/ccntechnologies/api/v1.0/get_student_ages', methods=['GET'])
@basic_auth.required
def get_student_ages():
    if not os.path.exists(STUDENT_FILE):
        return jsonify({"error": "Fichier introuvable"}), 404
    
    with open(STUDENT_FILE, 'r') as f:
        data = json.load(f)
    
    return jsonify(data)

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000, debug=True)