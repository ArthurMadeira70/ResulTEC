import cv2
import numpy as np
import sys
import json

ALTERNATIVAS = ["A", "B", "C", "D", "E"]

def detectar_respostas(img_path):
    img = cv2.imread(img_path)
    if img is None:
        return {"erro": "Não consegui abrir a imagem"}


    gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)
    blur = cv2.GaussianBlur(gray, (5, 5), 0)
    _, thresh = cv2.threshold(
        blur, 0, 255, cv2.THRESH_BINARY_INV + cv2.THRESH_OTSU
    )

    contours, _ = cv2.findContours(
        thresh, cv2.RETR_EXTERNAL, cv2.CHAIN_APPROX_SIMPLE
    )

    bolhas = []
    for c in contours:
        (x, y, w, h) = cv2.boundingRect(c)
        area = cv2.contourArea(c)
        if area < 150 or area > 800:  
            continue
        if w < 10 or h < 10:
            continue
        bolhas.append((x, y, w, h))

    if not bolhas:
        return {"erro": "Nenhuma bolha detectada"}


    bolhas = sorted(bolhas, key=lambda b: (b[1] // 20, b[0]))

    questoes = {}
    questao_num = 1
    opcoes_por_questao = 5

    for i in range(0, len(bolhas), opcoes_por_questao):
        grupo = bolhas[i : i + opcoes_por_questao]
        if len(grupo) != 5:
            continue
        grupo = sorted(grupo, key=lambda b: b[0]) 
        marcada = None
        maior_preenchimento = 0

        for j, (x, y, w, h) in enumerate(grupo):
            roi = thresh[y : y + h, x : x + w]
            preenchimento = cv2.countNonZero(roi) / float(w * h)
            if preenchimento > maior_preenchimento and preenchimento > 0.35:
                maior_preenchimento = preenchimento
                marcada = ALTERNATIVAS[j]

        questoes[questao_num] = marcada if marcada else "-"
        questao_num += 1

    return questoes


if __name__ == "__main__":
    if len(sys.argv) < 2:
        print(json.dumps({"erro": "Nenhuma imagem recebida"}))
        sys.exit(1)

    caminho = sys.argv[1]
    resultado = detectar_respostas(caminho)

    print(json.dumps(resultado, ensure_ascii=False))
