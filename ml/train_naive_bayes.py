"""
Pipeline Pelatihan & Evaluasi Model Machine Learning
Multinomial Naive Bayes + Pembobotan TF-IDF (Sastrawi Stemming)
Platform Kesehatan Mental Digital Kutai Kathana (KUTKATHA)

Menghasilkan:
- ml/models/naive_bayes_pipeline.joblib
- storage/app/ml/naive_bayes_model.json
- ml/outputs/metrics_report.json
- ml/outputs/confusion_matrix_naive_bayes.png
- ml/outputs/classification_metrics_chart.png
"""

import json
import os
import re
from typing import Dict, List

import joblib
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
import numpy as np
import pandas as pd
import seaborn as sns
from Sastrawi.Stemmer.StemmerFactory import StemmerFactory
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics import (
    accuracy_score,
    classification_report,
    confusion_matrix,
    f1_score,
    precision_score,
    recall_score,
)
from sklearn.model_selection import StratifiedKFold, cross_val_score, train_test_split
from sklearn.naive_bayes import MultinomialNB
from sklearn.pipeline import Pipeline

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
LARAVEL_ROOT = os.path.abspath(os.path.join(BASE_DIR, ".."))
DATASET_PATH = os.path.join(BASE_DIR, "dataset_keluhan_kutkatha.csv")
MODEL_DIR = os.path.join(BASE_DIR, "models")
OUTPUT_DIR = os.path.join(BASE_DIR, "outputs")
LARAVEL_ML_DIR = os.path.join(LARAVEL_ROOT, "storage", "app", "ml")

CLASS_ORDER = [
    "Depresi/Mendesak",
    "Stres Berat",
    "Kecemasan",
    "Umum/Stabil",
]

# Stopword Bahasa Indonesia (tanpa menghapus kata klinis/negasi penting seperti tidak/sulit/ingin/putus)
INDONESIAN_STOPWORDS = sorted({
    "yang", "dan", "di", "ke", "dari", "ini", "itu", "untuk", "dengan", "pada",
    "adalah", "juga", "karena", "atau", "sebagai", "dalam", "oleh", "bisa", "dapat",
    "akan", "sudah", "telah", "masih", "lagi", "hanya", "saja", "kalau", "jika",
    "bila", "saat", "ketika", "agar", "supaya", "tentang", "mengenai", "seperti",
    "bahwa", "pun", "nya", "ya", "dong", "sih", "nih", "lah", "kah", "aku", "saya",
    "kami", "kita", "mereka", "dia", "beliau", "anda", "para", "serta", "maupun",
    "namun", "tetapi", "tapi", "sedangkan", "sehingga", "yakni", "yaitu", "ialah",
    "oleh", "kepada", "terhadap", "antar", "antara", "sebuah", "suatu", "tiap",
    "setiap", "seluruh", "semua", "secara", "sangat", "amat", "paling", "lebih",
    "makin", "semakin", "terus", "selalu", "kerap", "sering", "kadang", "mulai",
    "sampai", "hingga", "selama", "sejak", "usai", "setelah", "sebelum", "menjadi",
    "jadi", "membuat", "membuatnya", "merasa", "rasa", "rasanya", "terasa", "ada",
    "hal", "kali", "hari", "bulan", "tahun", "minggu", "malam", "pagi", "siang",
    "sore", "akhir", "ini", "pun", "mohon", "tolong", "apakah", "bagaimana",
})

_STEMMER = StemmerFactory().create_stemmer()
_STEM_CACHE: Dict[str, str] = {}


def stem_token(tok: str) -> str:
    if tok not in _STEM_CACHE:
        _STEM_CACHE[tok] = _STEMMER.stem(tok)
    return _STEM_CACHE[tok]


def preprocess_indonesian_text(text: str) -> str:
    """
    Tahapan NLP (3.3.2.6):
    1. Case folding
    2. Cleaning karakter non-alfanumerik
    3. Tokenizing
    4. Stopword removal
    5. Stemming Sastrawi
    """
    if not isinstance(text, str):
        return ""
    lowered = text.lower().strip()
    cleaned = re.sub(r"[^a-z0-9\s]", " ", lowered)
    tokens = cleaned.split()
    filtered = [t for t in tokens if len(t) > 1 and t not in INDONESIAN_STOPWORDS]
    stemmed = [stem_token(t) for t in filtered]
    stemmed = [s for s in stemmed if s and s not in INDONESIAN_STOPWORDS]
    return " ".join(stemmed)


def build_stem_dictionary(texts: List[str]) -> Dict[str, str]:
    """Ekspor kamus token->stem agar inferensi PHP fallback identik secara matematis."""
    for text in texts:
        cleaned = re.sub(r"[^a-z0-9\s]", " ", str(text).lower().strip())
        for tok in cleaned.split():
            if len(tok) > 1:
                stem_token(tok)
    return dict(_STEM_CACHE)


def main():
    os.makedirs(MODEL_DIR, exist_ok=True)
    os.makedirs(OUTPUT_DIR, exist_ok=True)
    os.makedirs(LARAVEL_ML_DIR, exist_ok=True)

    df = pd.read_csv(DATASET_PATH, encoding="utf-8")
    df["processed_text"] = df["text"].astype(str).apply(preprocess_indonesian_text)
    stem_dict = build_stem_dictionary(df["text"].astype(str).tolist())

    X = df["processed_text"].values
    y = df["sentiment_label"].values

    X_train, X_test, y_train, y_test = train_test_split(
        X, y, test_size=0.20, stratify=y, random_state=42
    )

    pipeline = Pipeline([
        (
            "tfidf",
            TfidfVectorizer(
                ngram_range=(1, 2),
                sublinear_tf=True,
                min_df=1,
                norm="l2",
                lowercase=False,
                token_pattern=r"(?u)\b\w+\b",
            ),
        ),
        ("nb", MultinomialNB(alpha=1.0)),
    ])

    pipeline.fit(X_train, y_train)
    y_pred = pipeline.predict(X_test)
    y_proba = pipeline.predict_proba(X_test)

    acc = float(accuracy_score(y_test, y_pred))
    prec_macro = float(precision_score(y_test, y_pred, average="macro", zero_division=0))
    rec_macro = float(recall_score(y_test, y_pred, average="macro", zero_division=0))
    f1_macro = float(f1_score(y_test, y_pred, average="macro", zero_division=0))
    prec_weighted = float(precision_score(y_test, y_pred, average="weighted", zero_division=0))
    rec_weighted = float(recall_score(y_test, y_pred, average="weighted", zero_division=0))
    f1_weighted = float(f1_score(y_test, y_pred, average="weighted", zero_division=0))

    cv = StratifiedKFold(n_splits=5, shuffle=True, random_state=42)
    cv_acc = cross_val_score(pipeline, X, y, cv=cv, scoring="accuracy")
    cv_f1 = cross_val_score(pipeline, X, y, cv=cv, scoring="f1_macro")

    cm = confusion_matrix(y_test, y_pred, labels=CLASS_ORDER)
    cls_report = classification_report(
        y_test, y_pred, labels=CLASS_ORDER, output_dict=True, zero_division=0
    )

    # Save scikit-learn joblib artifact + metadata
    joblib_payload = {
        "pipeline": pipeline,
        "stopwords": INDONESIAN_STOPWORDS,
        "class_order": CLASS_ORDER,
    }
    joblib_path = os.path.join(MODEL_DIR, "naive_bayes_pipeline.joblib")
    joblib.dump(joblib_payload, joblib_path)

    # Fit final copy or keep exact evaluated split model for 1:1 consistency with metrics report
    vec: TfidfVectorizer = pipeline.named_steps["tfidf"]
    nb: MultinomialNB = pipeline.named_steps["nb"]

    # Export exact parameters for zero-dependency pure-PHP mathematical fallback
    php_export = {
        "model_name": "Multinomial Naive Bayes + TF-IDF (n-gram 1..2, Sastrawi)",
        "train_size": int(len(X_train)),
        "test_size": int(len(X_test)),
        "total_dataset": int(len(df)),
        "alpha": float(nb.alpha),
        "sublinear_tf": True,
        "ngram_range": [1, 2],
        "vocab_size": int(len(vec.vocabulary_)),
        "classes": [str(c) for c in nb.classes_],
        "class_log_prior": [float(v) for v in nb.class_log_prior_],
        "feature_log_prob": [[float(x) for x in row] for row in nb.feature_log_prob_],
        "idf": [float(v) for v in vec.idf_],
        "vocabulary": {str(k): int(v) for k, v in vec.vocabulary_.items()},
        "stopwords": INDONESIAN_STOPWORDS,
        "stem_cache": stem_dict,
    }
    json_model_path = os.path.join(LARAVEL_ML_DIR, "naive_bayes_model.json")
    with open(json_model_path, "w", encoding="utf-8") as f:
        json.dump(php_export, f, ensure_ascii=False)

    # Save metrics report JSON
    per_class = {}
    for idx_c, cname in enumerate(CLASS_ORDER):
        tp = int(cm[idx_c, idx_c])
        fn = int(cm[idx_c, :].sum() - tp)
        fp = int(cm[:, idx_c].sum() - tp)
        tn = int(cm.sum() - tp - fn - fp)
        per_class[cname] = {
            "precision": round(float(cls_report[cname]["precision"]), 4),
            "recall": round(float(cls_report[cname]["recall"]), 4),
            "f1_score": round(float(cls_report[cname]["f1-score"]), 4),
            "support": int(cls_report[cname]["support"]),
            "tp": tp,
            "fp": fp,
            "fn": fn,
            "tn": tn,
        }

    metrics_payload = {
        "model": "Multinomial Naive Bayes (alpha=1.0) + TF-IDF (ngram 1..2)",
        "preprocessing": "Case Folding -> Cleaning -> Tokenizing -> Indonesian Stopword Removal -> Sastrawi Stemming",
        "dataset": {
            "total": int(len(df)),
            "train_count": int(len(X_train)),
            "test_count": int(len(X_test)),
            "split_ratio": "80:20 Stratified",
            "class_counts": {str(k): int(v) for k, v in df["sentiment_label"].value_counts().items()},
            "vocab_size": int(len(vec.vocabulary_)),
        },
        "test_metrics": {
            "accuracy": round(acc, 4),
            "accuracy_percent": round(acc * 100, 2),
            "precision_macro": round(prec_macro, 4),
            "recall_macro": round(rec_macro, 4),
            "f1_macro": round(f1_macro, 4),
            "f1_macro_percent": round(f1_macro * 100, 2),
            "precision_weighted": round(prec_weighted, 4),
            "recall_weighted": round(rec_weighted, 4),
            "f1_weighted": round(f1_weighted, 4),
        },
        "cross_validation_5fold": {
            "accuracy_folds": [round(float(x), 4) for x in cv_acc],
            "accuracy_mean": round(float(cv_acc.mean()), 4),
            "accuracy_std": round(float(cv_acc.std()), 4),
            "f1_macro_mean": round(float(cv_f1.mean()), 4),
            "f1_macro_std": round(float(cv_f1.std()), 4),
        },
        "confusion_matrix": {
            "labels": CLASS_ORDER,
            "matrix": cm.tolist(),
        },
        "per_class": per_class,
    }
    metrics_path = os.path.join(OUTPUT_DIR, "metrics_report.json")
    with open(metrics_path, "w", encoding="utf-8") as f:
        json.dump(metrics_payload, f, ensure_ascii=False, indent=2)

    # Chart 1: Confusion Matrix Heatmap (high-res, clean white background)
    plt.rcParams["font.family"] = "DejaVu Sans"
    fig, ax = plt.subplots(figsize=(8.2, 6.2), dpi=220)
    short_labels = ["Depresi/\nMendesak", "Stres\nBerat", "Kecemasan", "Umum/\nStabil"]
    sns.heatmap(
        cm,
        annot=True,
        fmt="d",
        cmap="Blues",
        cbar=True,
        xticklabels=short_labels,
        yticklabels=short_labels,
        linewidths=0.8,
        linecolor="#CBD5E1",
        annot_kws={"size": 13, "weight": "bold"},
        ax=ax,
    )
    ax.set_title(
        f"Confusion Matrix Multinomial Naive Bayes + TF-IDF\n"
        f"(Data Uji Stratified 20%, n={len(X_test)} | Accuracy = {acc*100:.2f}% | Macro F1 = {f1_macro*100:.2f}%)",
        fontsize=12,
        fontweight="bold",
        pad=14,
        color="#0F172A",
    )
    ax.set_xlabel("Kelas Prediksi Model", fontsize=11, fontweight="bold", labelpad=10)
    ax.set_ylabel("Kelas Aktual (Ground Truth)", fontsize=11, fontweight="bold", labelpad=10)
    fig.tight_layout()
    cm_png = os.path.join(OUTPUT_DIR, "confusion_matrix_naive_bayes.png")
    fig.savefig(cm_png, dpi=220, facecolor="white")
    plt.close(fig)

    # Chart 2: Per-Class Precision, Recall, F1-Score Bar Chart
    fig2, ax2 = plt.subplots(figsize=(8.6, 5.0), dpi=220)
    x_pos = np.arange(len(CLASS_ORDER))
    width = 0.25
    precs = [per_class[c]["precision"] * 100 for c in CLASS_ORDER]
    recs = [per_class[c]["recall"] * 100 for c in CLASS_ORDER]
    f1s = [per_class[c]["f1_score"] * 100 for c in CLASS_ORDER]

    b1 = ax2.bar(x_pos - width, precs, width, label="Precision (%)", color="#1D4ED8")
    b2 = ax2.bar(x_pos, recs, width, label="Recall (%)", color="#0D9488")
    b3 = ax2.bar(x_pos + width, f1s, width, label="F1-Score (%)", color="#F59E0B")

    for bars in (b1, b2, b3):
        for bar in bars:
            h = bar.get_height()
            ax2.annotate(
                f"{h:.1f}%",
                xy=(bar.get_x() + bar.get_width() / 2, h),
                xytext=(0, 3),
                textcoords="offset points",
                ha="center",
                va="bottom",
                fontsize=8.5,
                fontweight="bold",
            )

    ax2.axhline(75.0, color="#DC2626", linestyle="--", linewidth=1.2, label="Target Minimum NFR-03 (75%)")
    ax2.set_ylim(0, 118)
    ax2.set_xticks(x_pos)
    ax2.set_xticklabels(CLASS_ORDER, fontsize=10, fontweight="bold")
    ax2.set_ylabel("Persentase Capaian (%)", fontsize=10.5, fontweight="bold")
    ax2.set_title(
        f"Evaluasi Precision, Recall, dan F1-Score per Kelas Sentimen\n"
        f"(5-Fold CV Accuracy = {cv_acc.mean()*100:.2f}% ± {cv_acc.std()*100:.2f}% | Fitur TF-IDF = {len(vec.vocabulary_)} n-gram)",
        fontsize=11.5,
        fontweight="bold",
        pad=32,
        color="#0F172A",
    )
    ax2.grid(axis="y", linestyle=":", alpha=0.5)
    ax2.legend(
        loc="lower center",
        bbox_to_anchor=(0.5, 1.005),
        ncol=4,
        frameon=True,
        fontsize=8.2,
    )
    fig2.tight_layout()
    bar_png = os.path.join(OUTPUT_DIR, "classification_metrics_chart.png")
    fig2.savefig(bar_png, dpi=220, facecolor="white")
    plt.close(fig2)

    print("=== TRAINING COMPLETE ===")
    print(f"Dataset: {len(df)} | Train: {len(X_train)} | Test: {len(X_test)} | Vocab: {len(vec.vocabulary_)}")
    print(f"Test Accuracy: {acc*100:.2f}% | Macro F1: {f1_macro*100:.2f}%")
    print(f"5-Fold CV Accuracy: {cv_acc.mean()*100:.2f}% (+/- {cv_acc.std()*100:.2f}%)")
    print("Confusion Matrix:\n", cm)
    print("\nSaved:")
    print(" ", joblib_path)
    print(" ", json_model_path)
    print(" ", metrics_path)
    print(" ", cm_png)
    print(" ", bar_png)


if __name__ == "__main__":
    main()
