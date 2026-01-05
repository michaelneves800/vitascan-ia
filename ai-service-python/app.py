import os
import base64
import cv2
import numpy as np
from flask import Flask, request, jsonify
from flask_cors import CORS
from openai import OpenAI
from dotenv import load_dotenv
from werkzeug.utils import secure_filename

# Carregar variáveis de ambiente
load_dotenv()
client = OpenAI(api_key=os.getenv("OPENAI_API_KEY"))
app = Flask(__name__)
CORS(app)

# Configurações de diretórios
UPLOAD_FOLDER = 'uploads'
PROCESSED_FOLDER = 'processed'
os.makedirs(UPLOAD_FOLDER, exist_ok=True)
os.makedirs(PROCESSED_FOLDER, exist_ok=True)

def encode_image(image_path):
    """Converte imagem para base64 para a API da OpenAI."""
    with open(image_path, "rb") as image_file:
        return base64.b64encode(image_file.read()).decode('utf-8')

@app.route('/analyze-neuro', methods=['POST'])
def analyze_neuro():
    """Rota especializada em Neurologia e Oncologia Cerebral."""
    if 'file' not in request.files:
        return jsonify({"error": "Nenhum arquivo enviado"}), 400
    
    file = request.files['file']
    subtype = request.form.get('subtype', 'ATROFIA') # ATROFIA, BIOMARKERS, CONECTIVIDADE, CANCER
    
    filename = secure_filename(file.filename)
    filepath = os.path.join(UPLOAD_FOLDER, filename)
    file.save(filepath)

    # --- PROCESSAMENTO VISUAL COM OPENCV ---
    img = cv2.imread(filepath)
    gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)
    
    if subtype in ['ATROFIA', 'CANCER']:
        # Aplica Canny para destacar sulcos e massas tumorais
        processed_img = cv2.Canny(gray, 50, 150)
    else:
        # Melhora contraste para ver tecidos moles
        clahe = cv2.createCLAHE(clipLimit=2.0, tileGridSize=(8,8))
        processed_img = clahe.apply(gray)
    
    processed_filename = f"neuro_{filename}"
    processed_path = os.path.join(PROCESSED_FOLDER, processed_filename)
    cv2.imwrite(processed_path, processed_img)

    # --- ANÁLISE COM OPENAI GPT-4o ---
    base64_image = encode_image(filepath)
    
    # Prompt dinâmico baseado na especialidade
    prompts = {
        "ATROFIA": "Analise sinais de Alzheimer e atrofia do hipocampo.",
        "BIOMARKERS": "Analise proteínas Tau e Beta-amiloide no relatório de líquor.",
        "CONECTIVIDADE": "Analise falhas de conectividade sináptica ligadas à Esquizofrenia.",
        "CANCER": "Analise a presença de Germinomas ou massas na região pineal/supraselar. Verifique marcadores AFP e HCG-beta se presentes no texto."
    }

    instruction = prompts.get(subtype, "Analise o exame neurológico.")

    response = client.chat.completions.create(
        model="gpt-4o",
        messages=[
            {
                "role": "system", 
                "content": "Você é um Neurocientista e Oncologista IA. Retorne APENAS um JSON com: 'score' (0-100 de gravidade), 'classification' (diagnóstico provável), 'markers_found' (lista), 'findings' (detalhes técnicos) e 'recommendation'."
            },
            {
                "role": "user",
                "content": [
                    {"type": "text", "text": f"Subtipo de análise: {subtype}. {instruction}"},
                    {"type": "image_url", "image_url": {"url": f"data:image/jpeg;base64,{base64_image}"}}
                ],
            }
        ],
        response_format={ "type": "json_object" }
    )

    return jsonify({
        "status": "success",
        "processed_file": processed_path,
        "analysis": response.choices[0].message.content
    })

@app.route('/analyze-exam', methods=['POST'])
def analyze_exam():
    """Rota para exames gerais e hemogramas."""
    if 'file' not in request.files:
        return jsonify({"error": "Nenhum arquivo enviado"}), 400
        
    file = request.files['file']
    filename = secure_filename(file.filename)
    filepath = os.path.join(UPLOAD_FOLDER, filename)
    file.save(filepath)

    base64_image = encode_image(filepath)

    response = client.chat.completions.create(
        model="gpt-4o",
        messages=[
            {
                "role": "system", 
                "content": "Você é um assistente médico. Extraia marcadores de sangue. Retorne APENAS um JSON com a chave 'markers' contendo uma lista de objetos com: name, value, unit, reference_range."
            },
            {
                "role": "user",
                "content": [
                    {"type": "text", "text": "Extraia os dados deste exame:"},
                    {"type": "image_url", "image_url": {"url": f"data:image/jpeg;base64,{base64_image}"}}
                ],
            }
        ],
        response_format={ "type": "json_object" }
    )

    return jsonify({
        "status": "success",
        "data": response.choices[0].message.content
    })

if __name__ == '__main__':
    # Rodando na porta 5000 para comunicação com o Laravel
    app.run(host='0.0.0.0', port=5000, debug=True)