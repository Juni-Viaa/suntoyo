$response = Invoke-RestMethod -Uri "http://localhost:8010/api/categories" -Method GET
$response | ConvertTo-Json
