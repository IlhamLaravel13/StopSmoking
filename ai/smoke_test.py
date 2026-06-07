"""
Quick test to verify the AI environment is set up correctly
"""
try:
    import cv2
    print(f"OpenCV version: {cv2.__version__}")
except ImportError:
    print("OpenCV not installed. Run: pip install opencv-python")

try:
    from ultralytics import YOLO
    print(f"Ultralytics YOLO available")
except ImportError:
    print("Ultralytics not installed. Run: pip install ultralytics")

try:
    import numpy as np
    print(f"NumPy version: {np.__version__}")
except ImportError:
    print("NumPy not installed")

print("\nSmokeGuard AI Environment: OK" if all([
    'cv2' in dir(),
    'YOLO' in dir(),
    'np' in dir()
]) else "\nSome dependencies missing. Run: pip install -r requirements.txt")
