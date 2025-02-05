import cv2 as cv
from ultralytics import YOLO
import numpy as np
from helpers import rescaleFrame, processFrame, makeMeasurement, printResults

def measureWallFromVideo(modelPath, videoPath):
    detected_wall = False
    detected_paper = False

    paper_bbox = None 
    wall_bbox = None

    model = YOLO(modelPath)

    video = cv.VideoCapture(videoPath)

    measurements = []
    object_counts = {}

    if not video.isOpened():
        print("Error: Could not open video.")
    else:
        while True:
            ret, frame = video.read()

            if not ret:
                break

            resizedFrame = rescaleFrame(frame, 0.4)

            processedFrame = processFrame(resizedFrame)
            
            results = model.predict(resizedFrame, conf=0.7)

            detected_wall = False
            detected_paper = False
            paper_bbox = None
            wall_bbox = None

            for result in results:
                for box, label in zip(result.boxes.xyxy, result.boxes.cls):
                    x1, y1, x2, y2 = map(int, box)

                    label_name = model.names[int(label)]  
                    object_counts[label_name] = object_counts.get(label_name, 0) + 1

                    approx = np.array([[x1, y1], [x2, y1], [x2, y2], [x1, y2]], dtype=np.int32)

                    contours, _ = cv.findContours(processedFrame, cv.RETR_EXTERNAL, cv.CHAIN_APPROX_SIMPLE)
                    
                    for contour in contours:
                        approx = cv.approxPolyDP(contour, 0.02 * cv.arcLength(contour, True), True)

                        if label_name == "Paper":
                            detected_paper = True
                            paper_bbox = [x1, y1, x2, y2]
                            cv.rectangle(resizedFrame, (x1, y1), (x2, y2), (0, 255, 0), 2)
                        elif label_name == "Wall":
                            detected_wall = True
                            wall_bbox = [x1, y1, x2, y2]
                            cv.rectangle(resizedFrame, (x1, y1), (x2, y2), (0, 0, 255), 2)
                        break

            
                    if detected_wall and detected_paper and paper_bbox and wall_bbox:
                        paper_width_px = paper_bbox[2] - paper_bbox[0]
                        paper_height_px = paper_bbox[3] - paper_bbox[1]
                        wall_width_px = wall_bbox[2] - wall_bbox[0]
                        wall_height_px = wall_bbox[3] - wall_bbox[1]

                        makeMeasurement(
                            resizedFrame,
                            measurements,
                            approx,
                            paper_width_px,
                            paper_height_px,
                            wall_width_px,
                            wall_height_px
                        )

            cv.imshow('Processed Frame with A4 Detected and Wall Outline', processedFrame)
            cv.imshow('Normal image', resizedFrame)

            if cv.waitKey(1) & 0xFF == ord('q'):
                break

    printResults(measurements, object_counts, videoPath)

    video.release()
    cv.destroyAllWindows()
