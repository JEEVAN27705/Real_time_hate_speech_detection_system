import torch
import pandas as pd
import numpy as np
import re
from transformers import AutoTokenizer, AutoModelForSequenceClassification, Trainer, TrainingArguments
from datasets import Dataset
from sklearn.model_selection import train_test_split

df = pd.read_csv("hinglish_hate_speech_1000.csv")  # Your Hinglish CSV file with 'tweet' and 'label' columns

def clean_text(text):
    """ Clean and normalize Hinglish text """
    text = re.sub(r'[^A-Za-z0-9अ-हॠ-ॡा-ूे-ौंँ]', ' ', str(text))  # Remove special characters
    return text.lower().strip()

df["tweet_cleaned"] = df["tweet"].apply(clean_text)

model_name = "xlm-roberta-base"
tokenizer = AutoTokenizer.from_pretrained(model_name)
model = AutoModelForSequenceClassification.from_pretrained(model_name, num_labels=3)

def tokenize_function(examples):
    return tokenizer(examples["tweet_cleaned"], truncation=True, padding="max_length", max_length=128)


dataset = Dataset.from_pandas(df)


dataset = dataset.map(tokenize_function, batched=True)

dataset = dataset.rename_column("label", "labels")

dataset = dataset.remove_columns(["tweet"])

dataset = dataset.train_test_split(test_size=0.2)
train_dataset = dataset["train"]
test_dataset = dataset["test"]

training_args = TrainingArguments(
    output_dir="./hinglish_model",
    evaluation_strategy="epoch",
    save_strategy="epoch",
    per_device_train_batch_size=8,
    per_device_eval_batch_size=8,
    num_train_epochs=10,  # More epochs for better fine-tuning
    weight_decay=0.01,
    learning_rate=2e-5,  # Smaller learning rate for stability
    logging_dir="./logs",
)

trainer = Trainer(
    model=model,
    args=training_args,
    train_dataset=train_dataset,
    eval_dataset=test_dataset,
)

print("🚀 Fine-tuning the model...")
trainer.train()

model.save_pretrained("./xlm_roberta_hinglish_model")
tokenizer.save_pretrained("./xlm_roberta_hinglish_model")

print("✅ Model saved successfully!")
