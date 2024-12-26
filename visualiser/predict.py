from ultralytics import YOLO

train_name = 'train9'

model = YOLO(f"../runs/detect/{train_name}/weights/best.pt")

results = model.predict(
    source='test_videos/wall-three.mov',   
    save=True,                  
    save_txt=True,             
    show=True                  
)

print("Predictions completed. Check the 'runs/detect/predict' directory for the output.")

