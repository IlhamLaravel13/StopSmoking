"""
SmokeGuard AI Detector
Uses YOLOv8 to detect cigarette, smoke, and lighter via webcam
"""
import cv2
import numpy as np
from ultralytics import YOLO
import time
import threading
import json
import os
import requests
import base64
from datetime import datetime

class SmokeDetector:
    def __init__(self, api_url="http://localhost:8000/api", token=None):
        self.api_url = api_url
        self.token = token
        self.model = None
        self.cap = None
        self.running = False
        self.detection_count = 0
        self.last_warning_time = 0
        self.warning_cooldown = 30  # seconds
        self.confidence_threshold = 0.70
        self.screenshot_dir = os.path.join(os.path.dirname(__file__), '..', 'public', 'screenshots')
        os.makedirs(self.screenshot_dir, exist_ok=True)
        
        self.target_classes = ['cigarette', 'smoke', 'lighter']
        
    def load_model(self, model_path=None):
        if model_path and os.path.exists(model_path):
            self.model = YOLO(model_path)
        else:
            # Try to load a custom-trained model or use default
            custom_path = os.path.join(os.path.dirname(__file__), 'smoke_detection_model.pt')
            if os.path.exists(custom_path):
                self.model = YOLO(custom_path)
            else:
                print("No custom model found. Using YOLOv8n pretrained model.")
                print("NOTE: For production, train a custom model on cigarette/smoke/lighter dataset.")
                self.model = YOLO('yolov8n.pt')
                
        print(f"Model loaded: {self.model}")
        
    def start_webcam(self, camera_id=0):
        self.cap = cv2.VideoCapture(camera_id)
        if not self.cap.isOpened():
            print("Error: Could not open webcam")
            return False
        self.running = True
        print("Webcam started. Press 'q' to quit.")
        return True
        
    def capture_screenshot(self, frame):
        timestamp = datetime.now().strftime('%Y%m%d_%H%M%S')
        filename = f"detection_{timestamp}_{self.detection_count}.jpg"
        filepath = os.path.join(self.screenshot_dir, filename)
        cv2.imwrite(filepath, frame)
        return f"screenshots/{filename}"
    
    def send_detection(self, detected_object, confidence, screenshot_path, duration=0):
        try:
            headers = {'Accept': 'application/json'}
            if self.token:
                headers['Authorization'] = f'Bearer {self.token}'
            
            data = {
                'detected_object': detected_object,
                'confidence': round(confidence, 2),
                'screenshot_path': screenshot_path,
                'duration_seconds': duration,
                'detected_at': datetime.now().isoformat()
            }
            
            if screenshot_path:
                full_path = os.path.join(os.path.dirname(self.screenshot_dir), screenshot_path)
                if os.path.exists(full_path):
                    with open(full_path, 'rb') as f:
                        files = {'screenshot': f}
                        response = requests.post(
                            f'{self.api_url}/detections',
                            data=data,
                            files=files,
                            headers=headers,
                            timeout=10
                        )
                    return response
            else:
                response = requests.post(
                    f'{self.api_url}/detections',
                    json=data,
                    headers=headers,
                    timeout=10
                )
                return response
        except Exception as e:
            print(f"Error sending detection: {e}")
            return None
    
    def show_warning(self, detected_object, confidence):
        """Warning callback - would trigger frontend notifications"""
        print(f"\n⚠️  WARNING: {detected_object.upper()} detected!")
        print(f"   Confidence: {confidence:.1%}")
        print("   STOP SMOKING NOW!")
        
        warning_data = {
            'type': 'detection_warning',
            'title': 'Peringatan!',
            'message': f'Anda terdeteksi sedang merokok ({detected_object}: {confidence:.1%})',
            'detected_object': detected_object,
            'confidence': confidence,
            'timestamp': datetime.now().isoformat()
        }
        
        # Try to send notification to backend
        try:
            headers = {'Accept': 'application/json'}
            if self.token:
                headers['Authorization'] = f'Bearer {self.token}'
            if self.token:
                headers['Content-Type'] = 'application/json'
                response = requests.post(
                    f'{self.api_url}/notifications',
                    json=warning_data,
                    headers=headers,
                    timeout=5
                )
        except:
            pass
        
        return warning_data
    
    def run_detection(self):
        if not self.model or not self.cap:
            print("Model or webcam not initialized")
            return
        
        print("Starting real-time detection...")
        detection_start_time = None
        current_detection = None
        
        while self.running:
            ret, frame = self.cap.read()
            if not ret:
                print("Failed to grab frame")
                break
            
            # Run YOLO inference
            results = self.model(frame, conf=self.confidence_threshold, verbose=False)
            
            detected_objects = []
            
            for result in results:
                boxes = result.boxes
                if boxes is not None:
                    for box in boxes:
                        cls_id = int(box.cls[0])
                        conf = float(box.conf[0])
                        cls_name = self.model.names[cls_id] if hasattr(self.model, 'names') and cls_id in self.model.names else f"class_{cls_id}"
                        
                        # Check if detected object is in our target list
                        if cls_name.lower() in self.target_classes:
                            detected_objects.append({
                                'class': cls_name.lower(),
                                'confidence': conf,
                                'bbox': box.xyxy[0].tolist()
                            })
                            
                            # Draw bounding box
                            x1, y1, x2, y2 = map(int, box.xyxy[0].tolist())
                            color = (0, 0, 255)  # Red for warnings
                            label = f"{cls_name}: {conf:.2%}"
                            
                            cv2.rectangle(frame, (x1, y1), (x2, y2), color, 2)
                            cv2.putText(frame, label, (x1, y1 - 10), 
                                      cv2.FONT_HERSHEY_SIMPLEX, 0.5, color, 2)
            
            if detected_objects:
                if detection_start_time is None:
                    detection_start_time = time.time()
                    current_detection = detected_objects[0]
                    
                    # Check cooldown
                    current_time = time.time()
                    if current_time - self.last_warning_time > self.warning_cooldown:
                        self.last_warning_time = current_time
                        warning = self.show_warning(
                            current_detection['class'],
                            current_detection['confidence']
                        )
                        self.detection_count += 1
                        
                        # Capture screenshot
                        screenshot_path = self.capture_screenshot(frame)
                        
                        # Send to API
                        self.send_detection(
                            current_detection['class'],
                            current_detection['confidence'],
                            screenshot_path
                        )
            else:
                if detection_start_time is not None and current_detection:
                    # Detection ended - log duration
                    duration = int(time.time() - detection_start_time)
                    if duration > 2:  # Only log detections longer than 2 seconds
                        print(f"Detection ended: {current_detection['class']} - Duration: {duration}s")
                detection_start_time = None
                current_detection = None
            
            # Draw info overlay
            cv2.putText(frame, "SmokeGuard - Press 'q' to quit", (10, 30),
                       cv2.FONT_HERSHEY_SIMPLEX, 0.7, (255, 255, 255), 2)
            cv2.putText(frame, f"Detections: {self.detection_count}", (10, 60),
                       cv2.FONT_HERSHEY_SIMPLEX, 0.6, (0, 255, 0), 2)
            
            # Show frame
            cv2.imshow('SmokeGuard - Stop Smoking Detection', frame)
            
            # Check for quit
            if cv2.waitKey(1) & 0xFF == ord('q'):
                break
        
        self.cleanup()
    
    def cleanup(self):
        self.running = False
        if self.cap:
            self.cap.release()
        cv2.destroyAllWindows()
        print("\nSmokeGuard detector stopped.")

def main():
    import argparse
    parser = argparse.ArgumentParser(description='SmokeGuard AI Detector')
    parser.add_argument('--model', type=str, help='Path to custom YOLO model')
    parser.add_argument('--camera', type=int, default=0, help='Camera ID')
    parser.add_argument('--api-url', type=str, default='http://localhost:8000/api', help='Backend API URL')
    parser.add_argument('--token', type=str, help='Auth token')
    
    args = parser.parse_args()
    
    detector = SmokeDetector(api_url=args.api_url, token=args.token)
    detector.load_model(args.model)
    
    if detector.start_webcam(args.camera):
        detector.run_detection()

if __name__ == '__main__':
    main()
