#include <ESP8266WiFi.h>
#include <ESP8266HTTPClient.h>
#include <LiquidCrystal_I2C.h>
#include "config.local.h"

namespace {
constexpr uint8_t SENSOR_PIN = A0;
constexpr uint16_t ADC_CALIBRATION_MAX = 680;
constexpr uint32_t SAMPLE_INTERVAL_MS = 5000;
constexpr uint32_t WIFI_RETRY_INTERVAL_MS = 10000;

LiquidCrystal_I2C lcd(0x27, 16, 2);
uint32_t lastSampleAt = 0;
uint32_t lastWifiAttemptAt = 0;

int readTurbidityDemo() {
  const int raw = constrain(analogRead(SENSOR_PIN), 0, ADC_CALIBRATION_MAX);
  return map(raw, 0, ADC_CALIBRATION_MAX, 100, 0);
}

const char* statusForDemoValue(int value) {
  if (value < 5) return "AIR MINUM*";
  if (value <= 25) return "AIR BERSIH";
  return "AIR KERUH";
}

void showReading(int value) {
  lcd.setCursor(0, 0);
  lcd.print("Turbidity:      ");
  lcd.setCursor(11, 0);
  lcd.print(value);
  lcd.print("   ");
  lcd.setCursor(0, 1);
  lcd.print("                ");
  lcd.setCursor(0, 1);
  lcd.print(statusForDemoValue(value));
  Serial.printf("demo_value=%d status=%s\n", value, statusForDemoValue(value));
}

bool connectWifiIfNeeded() {
  if (WiFi.status() == WL_CONNECTED) return true;
  const uint32_t now = millis();
  if (now - lastWifiAttemptAt >= WIFI_RETRY_INTERVAL_MS) {
    lastWifiAttemptAt = now;
    WiFi.disconnect();
    WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
  }
  return false;
}

void sendReading(int value) {
  if (WiFi.status() != WL_CONNECTED) return;
  WiFiClient client;
  HTTPClient http;
  if (!http.begin(client, String(MEASUREMENT_URL))) {
    Serial.println("HTTP begin failed");
    return;
  }
  http.setTimeout(4000);
  http.addHeader("Content-Type", "application/json");
  http.addHeader("X-Device-Token", DEVICE_TOKEN);
  const String payload = String("{\"value\":") + value + "}";
  const int statusCode = http.POST(payload);
  Serial.printf("measurement POST status=%d\n", statusCode);
  http.end();
}
}  // namespace

void setup() {
  Serial.begin(115200);
  lcd.init();
  lcd.backlight();
  lcd.setCursor(0, 0);
  lcd.print("Water monitor");
  WiFi.mode(WIFI_STA);
  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
  lastWifiAttemptAt = millis();
}

void loop() {
  connectWifiIfNeeded();
  const uint32_t now = millis();
  if (now - lastSampleAt < SAMPLE_INTERVAL_MS) {
    delay(20);
    return;
  }
  lastSampleAt = now;
  const int value = readTurbidityDemo();
  showReading(value);
  sendReading(value);
}
