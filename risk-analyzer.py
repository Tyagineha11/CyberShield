from flask import Flask, request, jsonify

app = Flask(__name__)

@app.route('/analyze', methods=['POST'])
def analyze():
    data = request.json
    attempts = data.get("attempts", 0)

    if attempts > 5:
        risk = "high"
    elif attempts > 2:
        risk = "medium"
    else:
        risk = "low"

    return jsonify({"risk": risk})

if __name__ == "__main__":
    app.run(port=5000)