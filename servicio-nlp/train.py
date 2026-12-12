import joblib
import pandas as pd
import matplotlib.pyplot as plt
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.linear_model import LogisticRegression
from sklearn.pipeline import Pipeline
from sklearn.model_selection import train_test_split
from sklearn.metrics import accuracy_score, classification_report, confusion_matrix, ConfusionMatrixDisplay

def main():
    df = pd.read_csv("dataset_incidencias.csv")
    print(f"Total de registros cargados: {len(df)}")
    print(df["area"].value_counts(), "\n")

    # División estratificada 75% entrenamiento (180) / 25% prueba (60) con random_state=42
    X_train, X_test, y_train, y_test = train_test_split(
        df["texto"],
        df["area"],
        test_size=0.25,
        stratify=df["area"],
        random_state=42
    )

    pipeline = Pipeline([
        ("tfidf", TfidfVectorizer(ngram_range=(1, 2), lowercase=True, strip_accents="unicode")),
        ("clf", LogisticRegression(C=5.0, max_iter=1000, random_state=42))
    ])

    pipeline.fit(X_train, y_train)
    y_pred = pipeline.predict(X_test)

    exactitud = accuracy_score(y_test, y_pred) * 100
    print("=== EVALUACIÓN DEL MODELO NLP (CP-003 / IND-01) ===")
    print(f"Exactitud en conjunto de prueba (n={len(X_test)}): {exactitud:.2f}% (Meta >= 85.0%)\n")
    print(classification_report(y_test, y_pred))

    # Guardar matriz de confusión (EV-003)
    cm = confusion_matrix(y_test, y_pred, labels=pipeline.classes_)
    disp = ConfusionMatrixDisplay(confusion_matrix=cm, display_labels=pipeline.classes_)
    fig, ax = plt.subplots(figsize=(8, 6))
    disp.plot(cmap="Blues", ax=ax, xticks_rotation=20)
    plt.title(f"Matriz de Confusión - Conjunto de Prueba (n={len(X_test)} | Exactitud={exactitud:.1f}%)")
    plt.tight_layout()
    plt.savefig("matriz_confusion.png", dpi=150)
    print("Gráfico guardado en: matriz_confusion.png")

    # Serializar modelo
    joblib.dump(pipeline, "modelo_incidencias.joblib")
    print("Modelo serializado guardado en: modelo_incidencias.joblib")

if __name__ == "__main__":
    main()
