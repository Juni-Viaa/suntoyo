$body = @{
    category_id = 1
    name = "Test Laptop"
    brand = "Dell"
    type = "XPS 13"
    description = "High-performance ultrabook for professionals"
    specification = @{
        cpu = "Intel i7"
        ram = "16GB"
        storage = "512GB SSD"
    }
} | ConvertTo-Json

$headers = @{
    "Content-Type" = "application/json"
    "Accept" = "application/json"
}

try {
    $response = Invoke-RestMethod -Uri "http://localhost:8010/api/items" -Method POST -Body $body -Headers $headers -ErrorAction Stop
    $response | ConvertTo-Json
    Write-Host "Item created successfully!"
} catch {
    Write-Host "Error Response:"
    Write-Host $_.Exception.Response.StatusCode
    Write-Host $_.Exception.Message
}
