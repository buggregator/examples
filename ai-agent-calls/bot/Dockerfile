FROM python:3.12-slim
WORKDIR /app
RUN pip install --no-cache-dir --root-user-action=ignore openai==3.76.1
COPY . .
CMD ["sleep", "infinity"]
