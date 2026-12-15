"""
Layanan Inferensi HTTP Machine Learning (Flask)
Model: Multinomial Naive Bayes + TF-IDF (Sastrawi Stemming)
Endpoint: http://127.0.0.1:5000/predict
"""

import os
import joblib
from flask import Flask, jsonify, request
from train_naive_bayes import CLASS_ORDER, preprocess_indonesian_text

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODEL_PATH = os.path.join(BASE_DIR, "models", "naive_bayes_pipeline.joblib")

app = Flask(__name__)

_payload = joblib.load(MODEL_PATH)
PIPELINE = _payload["pipeline"]
CLASSES = [str(c) for c in PIPELINE.named_steps["nb"].classes_]


@app.get("/health")
def health():
    return jsonify({
        "status": "ok",
        "model": "Multinomial Naive Bayes + TF-IDF",
        "classes": CLASSES,
    })


@app.post("/predict")
def predict():
    data = request.get_json(silent=True) or {}
    text = str(data.get("text") or "").strip()
    if not text:
        return jsonify({
            "sentiment_label": "Umum/Stabil",
            "priority_score": 0.50,
            "confidence_percent": 50,
            "probabilities": {c: (0.50 if c == "Umum/Stabil" else 0.1667) for c in CLASS_ORDER},
            "processed_text": "",
            "is_dummy": False,
            "model_source": "python_flask_mnb_tfidf",
        })

    processed = preprocess_indonesian_text(text)
    if not processed:
        return jsonify({
            "sentiment_label": "Umum/Stabil",
            "priority_score": 0.50,
            "confidence_percent": 50,
            "probabilities": {c: 0.25 for c in CLASS_ORDER},
            "processed_text": "",
            "is_dummy": False,
            "model_source": "python_flask_mnb_tfidf",
        })

    proba = PIPELINE.predict_proba([processed])[0]
    best_idx = int(proba.argmax())
    label = CLASSES[best_idx]
    score = round(float(proba[best_idx]), 4)
    probs_dict = {CLASSES[i]: round(float(proba[i]), 4) for i in range(len(CLASSES))}

    return jsonify({
        "sentiment_label": label,
        "priority_score": score,
        "confidence_percent": int(round(score * 100)),
        "probabilities": probs_dict,
        "processed_text": processed,
        "is_dummy": False,
        "model_source": "python_flask_mnb_tfidf",
    })


if __name__ == "__main__":
    port = int(os.getenv("ML_PORT", "5000"))
    app.run(host="127.0.0.1", port=port, debug=False)
