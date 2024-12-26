import cv2

video_name = 'wall-three'

def extract_frames(video_name, video_path, output_folder):
    cap = cv2.VideoCapture(video_path)

    frame_count = int(cap.get(cv2.CAP_PROP_FRAME_COUNT))
    fps = int(cap.get(cv2.CAP_PROP_FPS))
    
    count = 0

    while True:
        ret, frame = cap.read()

        if not ret:
            break

        frame_filename = f"{output_folder}/{video_name}_frame_{count:04d}.jpg"

        cv2.imwrite(frame_filename, frame)

        count += 1

    cap.release()

# Example usage
video_path = f"test_videos/{video_name}.mov"
output_folder = f"data/images"

extract_frames(video_name, video_path, output_folder)
