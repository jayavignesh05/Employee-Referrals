<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Referral Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">

<div class="container">
    <h2 class="mb-4 text-center">Referral Tracking System</h2>

    <div class="card shadow-sm mb-5">
        <div class="card-header bg-primary text-white">Add New Referral</div>
        <div class="card-body">
            <form id="referralForm">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label>Referrer Name</label>
                        <input type="text" id="name" class="form-control" placeholder="Ex: Karthik" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Referrer ID (referrals_no)</label>
                        <input type="number" id="referrals_no" class="form-control" placeholder="Ex: 2010" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>New User ID (unique_ids)</label>
                        <input type="number" id="unique_ids" class="form-control" placeholder="Ex: 1234" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-success">Add Referral</button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Referrer ID</th>
                        <th>Referred User ID</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php
                    $apiUrl = "http://localhost:5000/api/referrals";
                    $jsonData = @file_get_contents($apiUrl);
                    if ($jsonData) {
                        $referrals = json_decode($jsonData, true);
                        foreach ($referrals as $row) {
                            echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>{$row['name']}</td>
                                    <td>{$row['referrals_no']}</td>
                                    <td>{$row['unique_ids']}</td>
                                  </tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // JavaScript to handle the form submission
    document.getElementById('referralForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        // 1. Get values from inputs
        const data = {
            name: document.getElementById('name').value,
            referrals_no: parseInt(document.getElementById('referrals_no').value),
            unique_ids: parseInt(document.getElementById('unique_ids').value)
        };

        // 2. Send to Node Backend
        try {
            const response = await fetch('http://localhost:5000/api/referrals', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });

            if (response.ok) {
                alert("Referral Added!");
                location.reload(); // Refresh to see the new data
            } else {
                alert("Error adding data");
            }
        } catch (error) {
            console.error("Error:", error);
            alert("Server is offline?");
        }
    });
</script>

</body>
</html>