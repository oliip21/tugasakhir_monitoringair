const test = require("node:test");
const assert = require("node:assert/strict");
const fs = require("node:fs");
const path = require("node:path");

const root = path.join(__dirname, "..");
const read = file => fs.readFileSync(path.join(root, file), "utf8");

test("Arduino credentials are external local config, not hardcoded", () => {
  const sketch = read("arduino/monitoring_kekeruhan.ino");
  const example = read("arduino/config.example.h");
  assert.match(sketch, /#include "config\.local\.h"/);
  assert.doesNotMatch(sketch, /const\s+char\s*\*\s*(?:ssid|password)\s*=/i);
  assert.doesNotMatch(sketch, /192\.168\.\d+\.\d+/i);
  assert.match(read(".gitignore"), /arduino\/config\.local\.h/);
  assert.match(example, /YOUR_LAB_WIFI_SSID/);
});

test("measurement API requires POST, token, and bounded integer before DB insert", () => {
  const api = read("website/api/measurement.php");
  assert.match(api, /REQUEST_METHOD.*POST/);
  assert.match(api, /hash_equals/);
  assert.match(api, /is_int\(\$value\)/);
  assert.match(api, /\$value < 0 \|\| \$value > 100/);
  assert.match(api, /INSERT INTO measurements/);
  assert.doesNotMatch(api, /mysqli_error\(\$db\).*echo/i);
});

test("public UI escapes database values and does not mutate on reads", () => {
  const page = read("website/index.php");
  assert.match(page, /htmlspecialchars\(/);
  assert.match(page, /SELECT value, measured_at/);
  assert.doesNotMatch(page, /INSERT INTO|UPDATE measurements/i);
});
