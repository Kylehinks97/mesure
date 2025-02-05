import cv2 as cv

A4_WIDTH_MM = 210
A4_HEIGHT_MM = 297

def rescaleFrame(frame, scale=0.5):
    width = int(frame.shape[1] * scale)
    height = int(frame.shape[0] * scale)

    dimensions = (width, height)

    return cv.resize(frame, dimensions, interpolation=cv.INTER_AREA)

def processFrame(resizedFrame, clipLimit=2.0, cannyHigh=20, cannyLow=70):
    gray = cv.cvtColor(resizedFrame, cv.COLOR_BGR2GRAY)

    clahe = cv.createCLAHE(clipLimit, tileGridSize=(6, 6))
    enhanced_gray = clahe.apply(gray)
    
    canny = cv.Canny(enhanced_gray, cannyHigh, cannyLow)

    kernel = cv.getStructuringElement(cv.MORPH_RECT, (4, 4))
    edge = cv.morphologyEx(canny, cv.MORPH_CLOSE, kernel)

    return edge

def calculateAverageMeasurement(measurements):
    total_width = 0
    total_height = 0

    count = len(measurements)

    if count == 0:
        return None

    for measurement in measurements:
        total_width += measurement['width']
        total_height += measurement['height']

    average_width = round(total_width / count)
    average_height = round(total_height / count)

    return {'average_width': average_width, 'average_height': average_height}

def makeMeasurement(frame, measurements, approx, paper_width_px, paper_height_px, wall_width_px, wall_height_px):
    A4_WIDTH_MM = 210
    A4_HEIGHT_MM = 297

    cv.drawContours(frame, [approx], -1, (0, 255, 0), 2)

    if paper_width_px == 0 or paper_height_px == 0:
        print("Error: Detected paper dimensions are zero.")
        return

    scale_x = A4_WIDTH_MM / paper_width_px
    scale_y = A4_HEIGHT_MM / paper_height_px

    wall_width_mm = wall_width_px * scale_x
    wall_height_mm = wall_height_px * scale_y

    measurements.append({'width': wall_width_mm, 'height': wall_height_mm})

    print(f"Width: {wall_width_mm:.2f} mm, Height: {wall_height_mm:.2f} mm")

def printResults(measurements, object_counts, videoPath):
    divider = '------------------------------------------------------------------------------------------------------------------'
    average_measurement = calculateAverageMeasurement(measurements)

    print(divider)
    print(f"Measurements used: {len(measurements)}")

    if average_measurement:    
        print(f"Average width: {average_measurement['average_width']}mm, Average height: {average_measurement['average_height']}mm")

    width, height = printExpectedResults(videoPath)

    print(divider)

    printDifferences(width, height, average_measurement['average_width'], average_measurement['average_height'])

    print(divider)

    for label, count in object_counts.items():
        print(f"{label}: {count} detections")

    print(divider)

    print(measurements)

    print(divider)

def printExpectedResults(videoPath):
    return_string = 'Expected: '

    height = ''
    width = ''

    if videoPath == 'test_videos/wall-one.mov':
        width = '3800'
        height = '2200'
    if videoPath == 'test_videos/wall-two.mov':
        width = '955'
        height = '2060'
    if videoPath == 'test_videos/wall-three.mov':
        width = '650'
        height = '2370'

    print(return_string + width + 'mm' + ' x ' + height + 'mm')

    return width, height

def printDifferences(width, height, average_width, average_height):
    width = int(width)
    height = int(height)
    average_width = int(average_width)
    average_height = int(average_height)

    print('Differences:')

    indent = '  '

    height_diff = abs(average_height - height)
    width_diff = abs(average_width - width)

    height_percentage_diff = (height_diff / height) * 100 if height != 0 else 0
    width_percentage_diff = (width_diff / width) * 100 if width != 0 else 0

    print(f"{indent}Height: {height_diff}mm ({height_percentage_diff:.2f}%)")
    print(f"{indent}Width: {width_diff}mm ({width_percentage_diff:.2f}%)")
