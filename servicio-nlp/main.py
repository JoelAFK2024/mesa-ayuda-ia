from fastapi import FastAPI, HTTPException
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel, Field
import joblib
import os
import time

app = FastAPI(
    title="Microservicio NLP - Mesa de Ayuda TI",
    description="Clasificación automática de incidencias mediante TF-IDF (1-2 gramas) y Regresión Logística",
    version="1.0.0"
)

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_methods=["*"],
    allow_headers=["*"],
)

MODEL_PATH = "modelo_incidencias.joblib"
if not os.path.exists(MODEL_PATH):
    raise RuntimeError("No se encontró 'modelo_incidencias.joblib'. Ejecuta primero: python train.py")

modelo = joblib.load(MODEL_PATH)

class IncidenciaRequest(BaseModel):
    texto: str = Field(..., min_length=1, max_length=1200, description="Asunto y descripción de la incidencia")

@app.get("/health")
def health_check():
    '''Endpoint de monitoreo para evitar arranque en frío (Acción MJ-03).'''
    return {
        "status": "ok",
        "service": "nlp-clasificador",
        "version": "1.0.0",
        "model_loaded": True
    }

@app.post("/predict")
def predecir_area(payload: IncidenciaRequest):
    inicio = time.perf_counter()
    texto_limpio = payload.texto.strip()
    if not texto_limpio:
        raise HTTPException(status_code=422, detail="El texto no puede estar compuesto solo por espacios.")

    probabilidades = modelo.predict_proba([texto_limpio])[0]
    clases = modelo.classes_
    idx_max = int(probabilidades.argmax())

    area_predicha = str(clases[idx_max])
    confianza = float(probabilidades[idx_max])
    latencia_ms = round((time.perf_counter() - inicio) * 1000, 2)

    return {
        "area": area_predicha,
        "confidence": round(confianza, 4),
        "latencia_ms": latencia_ms,
        "probabilidades": {
            str(clase): round(float(prob), 4) for clase, prob in zip(clases, probabilidades)
        }
    }
