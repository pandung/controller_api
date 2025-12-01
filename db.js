const mysql = require("mysql2");

const db = mysql.createConnection({
    host: "localhost",
    user: "root",
    password: "",  // default Laragon memang kosong
    database: "israrante_api"
});

db.connect((err) => {
    if (err) {
        console.log("❌ Error connecting to database:", err);
        return;
    }
    console.log("✅ Database connected");
});

module.exports = db;
