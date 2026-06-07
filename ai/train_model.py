"""
SmokeGuard Model Training Script
Trains YOLOv8 on cigarette, smoke, and lighter detection
"""
from ultralytics import YOLO
import os

def train_model():
    # Load a pretrained model
    model = YOLO('yolov8n.pt')
    
    # Train the model
    results = model.train(
        data='smoking_dataset.yaml',  # Dataset configuration
        epochs=100,
        imgsz=640,
        batch=16,
        name='smoke_detection_model',
        patience=20,
        save=True,
        device='cpu'  # Change to 'cuda' if GPU available
    )
    
    # Export to ONNX
    model.export(format='onnx')
    
    print("Model training complete!")
    return model

if __name__ == '__main__':
    train_model()
