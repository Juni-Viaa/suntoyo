$response = Invoke-RestMethod -Uri "http://localhost:8010/api/catalog" -Method GET
$response | ConvertTo-Json -Depth 3
