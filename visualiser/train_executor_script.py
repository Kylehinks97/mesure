from ultralytics import YOLO

model = YOLO('yolo11n.pt')

model.train(data="train_config.yaml", epochs=1)

