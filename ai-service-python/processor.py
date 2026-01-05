import cv2
import numpy as np

def preprocess_for_ocr(image_path):
    # Carrega a imagem do exame
    img = cv2.imread(image_path)
    
    # Converte para tons de cinza (melhora a leitura do texto)
    gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)
    
    # Aplica um filtro para remover ruídos e aumentar o contraste
    processed_img = cv2.threshold(gray, 0, 255, cv2.THRESH_BINARY + cv2.THRESH_OTSU)[1]
    
    # Salva a imagem tratada para conferência
    output_path = image_path.replace("uploads", "processed")
    cv2.imwrite(output_path, processed_img)
    
    return output_path

print("Módulo de processamento visual pronto!")