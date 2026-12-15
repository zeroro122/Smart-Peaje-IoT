#include <WiFi.h>
#include <HTTPClient.h>
#include <SPI.h>
#include <MFRC522.h>
#include <ESP32Servo.h>
#include <ArduinoJson.h>

// CONFIGURACION WIFI
const char* ssid = "Jairox789";
const char* password = "12345678";

// SERVIDOR PHP
const char* servidor =
"http://10.146.46.55/smart_peaje/validar.php";

// PINES RFID
#define SS_PIN 5
#define RST_PIN 22

// PIN DEL SERVOMOTOR
#define SERVO_PIN 13

MFRC522 rfid(SS_PIN, RST_PIN);
Servo barrera;

// POSICIONES DEL SERVO
const int CERRADO = 0;
const int ABIERTO = 90;

// CONEXION WIFI
void conectarWiFi() {

  WiFi.mode(WIFI_STA);
  WiFi.begin(ssid, password);

  Serial.println("Conectando al WiFi...");

  unsigned long inicio = millis();

  while (WiFi.status() != WL_CONNECTED) {

    delay(500);
    Serial.print(".");

    if (millis() - inicio > 30000) {
      Serial.println("\nError de conexion WiFi");
      return;
    }
  }

  Serial.println("\nWiFi conectado correctamente");
  Serial.print("IP del ESP32: ");
  Serial.println(WiFi.localIP());
}

// CONFIGURACION INICIAL
void setup() {

  Serial.begin(115200);

  // Inicializar RFID
  SPI.begin(18, 19, 23, SS_PIN);
  rfid.PCD_Init();

  // Inicializar servomotor
  barrera.setPeriodHertz(50);
  barrera.attach(SERVO_PIN, 500, 2400);
  barrera.write(CERRADO);

  Serial.println("==========================");
  Serial.println("SMART PEAJE IoT");
  Serial.println("==========================");

  conectarWiFi();

  Serial.println("Sistema listo");
  Serial.println("Acerque una tarjeta RFID");
}

// PROGRAMA PRINCIPAL
void loop() {

  // Verificar conexion WiFi
  if (WiFi.status() != WL_CONNECTED) {

    barrera.write(CERRADO);

    conectarWiFi();

    delay(1000);
    return;
  }

  // Detectar tarjeta
  if (!rfid.PICC_IsNewCardPresent()) {
    return;
  }

  if (!rfid.PICC_ReadCardSerial()) {
    return;
  }

  // Obtener UID
  String uid = "";

  for (byte i = 0; i < rfid.uid.size; i++) {

    if (rfid.uid.uidByte[i] < 0x10) {
      uid += "0";
    }

    uid += String(rfid.uid.uidByte[i], HEX);
  }

  uid.toUpperCase();

  rfid.PICC_HaltA();
  rfid.PCD_StopCrypto1();

  Serial.println("--------------------------");
  Serial.println("Tarjeta detectada");
  Serial.print("UID: ");
  Serial.println(uid);

  // Consultar servidor PHP
  HTTPClient http;

  http.begin(servidor);
  http.setTimeout(5000);

  http.addHeader(
    "Content-Type",
    "application/x-www-form-urlencoded"
  );

  String datos = "uid=" + uid;

  int codigoHTTP = http.POST(datos);

  Serial.print("Codigo HTTP: ");
  Serial.println(codigoHTTP);

  if (codigoHTTP == 200) {

    String respuesta = http.getString();

    Serial.println("Respuesta del servidor:");
    Serial.println(respuesta);

    JsonDocument doc;

    DeserializationError error =
      deserializeJson(doc, respuesta);

    if (!error) {

      String estado = doc["estado"] | "";
      String nombre = doc["nombre"] | "";
      String uidRespuesta = doc["uid"] | "";

      Serial.print("Usuario: ");
      Serial.println(nombre);

      Serial.print("Estado: ");
      Serial.println(estado);

      if (estado == "PERMITIDO" &&
          uidRespuesta == uid) {

        Serial.println("ACCESO PERMITIDO");
        Serial.println("Abriendo barrera...");

        barrera.write(ABIERTO);

        delay(3000);

        barrera.write(CERRADO);

        Serial.println("Barrera cerrada");

      } else {

        Serial.println("ACCESO DENEGADO");
        barrera.write(CERRADO);
      }

    } else {

      Serial.println("Error al interpretar JSON");
      barrera.write(CERRADO);
    }

  } else {

    Serial.println("Error de comunicacion con servidor");
    barrera.write(CERRADO);
  }

  http.end();

  Serial.println("--------------------------");
  Serial.println("Acerque otra tarjeta");

  delay(1500);
}