import json
import os
import sys

os.environ.setdefault("YOLO_VERBOSE", "False")

def detect_damage():
    try:
        from ultralytics import YOLO
        import cv2

        if len(sys.argv) >= 3:
            image_path = sys.argv[1]
            output_name = sys.argv[2]
        else:
            image_path = "C:/xampp/htdocs/SafeCar/uploads/test.jpg"
            output_name = "result.jpg"

        model_path = "C:/xampp/htdocs/SafeCar/AI/models/best.pt"
        if not os.path.exists(model_path):
            print(json.dumps({"error": f"model not found: {model_path}"}))
            return

        if not os.path.exists(image_path):
            print(json.dumps({"error": "image not found"}))
            return

        img = cv2.imread(image_path)
        if img is None:
            print(json.dumps({"error": "could not read image"}))
            return

        model = YOLO(model_path)

        # Run detection without verbose stdout or saving to runs/
        results = model(image_path, conf=0.15, verbose=False, save=False)

        class_names = model.names
        damages = []
        scores = []
        img_h, img_w = img.shape[:2]

        for r in results:
            for box in r.boxes:
                x1, y1, x2, y2 = map(int, box.xyxy[0])
                x1 = max(0, min(x1, img_w - 1))
                y1 = max(0, min(y1, img_h - 1))
                x2 = max(0, min(x2, img_w - 1))
                y2 = max(0, min(y2, img_h - 1))

                conf = float(box.conf[0]) * 100
                class_id = int(box.cls[0])
                name = class_names[class_id]

                damages.append(name)
                scores.append(conf)

                label = f"{name} {conf:.1f}%"

                # Draw bounding box
                cv2.rectangle(img, (x1, y1), (x2, y2), (0, 0, 255), 2)

                # Label background clamped inside image bounds
                (w, h), _ = cv2.getTextSize(label, cv2.FONT_HERSHEY_SIMPLEX, 0.5, 2)
                bg_top = max(0, y1 - h - 10)
                bg_bottom = max(h + 10, y1) if bg_top == 0 else y1
                bg_right = min(img_w - 1, x1 + w)
                cv2.rectangle(img, (x1, bg_top), (bg_right, bg_bottom), (0, 0, 255), -1)

                # Label text
                text_y = bg_bottom - 5
                cv2.putText(
                    img,
                    label,
                    (x1, text_y),
                    cv2.FONT_HERSHEY_SIMPLEX,
                    0.5,
                    (255, 255, 255),
                    2
                )

        damage_percent = max(scores) if scores else 0.0

        uploads_dir = "C:/xampp/htdocs/SafeCar/uploads"
        os.makedirs(uploads_dir, exist_ok=True)
        output_path = os.path.join(uploads_dir, output_name)
        if not cv2.imwrite(output_path, img):
            print(json.dumps({"error": "failed to write output image"}))
            return

        print(json.dumps({
            "damage_percent": round(damage_percent, 1),
            "damages": damages,
            "result_image": output_name
        }))

    except Exception as e:
        print(json.dumps({"error": str(e)}))

if __name__ == "__main__":
    detect_damage()
