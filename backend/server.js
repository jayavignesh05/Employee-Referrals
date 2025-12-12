const express = require('express');
const cors = require('cors');
const fs = require('fs');
const path = require('path');

const app = express();
const PORT = 5000;

app.use(cors());
app.use(express.json()); // <--- IMPORTANT: This lets Node read JSON data sent from the frontend

const filePath = path.join(__dirname, 'referrals.json');

// 1. GET: Read Data (You already have this)
app.get('/api/referrals', (req, res) => {
    fs.readFile(filePath, 'utf8', (err, data) => {
        if (err) return res.status(500).json({ error: "Error reading file" });
        res.json(JSON.parse(data));
    });
});

// 2. POST: Add New Data (New Step)
app.post('/api/referrals', (req, res) => {
    const newEntry = req.body; // The data sent from PHP/Frontend

    // First, read the existing file
    fs.readFile(filePath, 'utf8', (err, data) => {
        if (err) return res.status(500).json({ error: "Error reading file" });

        const currentData = JSON.parse(data);
        
        // Auto-generate a simple ID based on the last item
        const newId = currentData.length > 0 ? currentData[currentData.length - 1].id + 1 : 1;
        newEntry.id = newId;

        // Add the new entry to the list
        currentData.push(newEntry);

        // Save the updated list back to the file
        fs.writeFile(filePath, JSON.stringify(currentData, null, 2), (err) => {
            if (err) return res.status(500).json({ error: "Error saving file" });
            
            res.json({ message: "Success!", added: newEntry });
        });
    });
});

app.listen(PORT, () => {
    console.log(`Server running on http://localhost:${PORT}`);
});