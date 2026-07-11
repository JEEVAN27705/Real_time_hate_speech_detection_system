from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware  # <--- ADD THIS
from pydantic import BaseModel
from transformers import AutoTokenizer, AutoModelForSequenceClassification
import torch

app = FastAPI()

# ✅ Add CORS middleware
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],  # You can restrict this to only localhost if needed
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# Load model
model_path = "xlm_roberta_hinglish_model"
tokenizer = AutoTokenizer.from_pretrained(model_path)
model = AutoModelForSequenceClassification.from_pretrained(model_path)

class Message(BaseModel):
    text: str

def get_prediction(text):
    inputs = tokenizer(text, return_tensors="pt", truncation=True, padding="max_length", max_length=128)
    with torch.no_grad():
        outputs = model(**inputs)
        logits = outputs.logits
        predicted_label = torch.argmax(logits).item()
    label_map = {0: "Hate", 1: "Offensive", 2: "Normal"}
    return label_map[predicted_label]

@app.post("/predict")
async def predict(message: Message):
    prediction = get_prediction(message.text)
    return {"category": prediction}
