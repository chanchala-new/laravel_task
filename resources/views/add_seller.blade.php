<!DOCTYPE html>
<html>
<head>
    <title>Seller Registration</title>
</head>
<body>

<h2>Seller Register</h2>

<form id="sellerForm">
    @csrf
    <input type="text" name="name" placeholder="Name"><br><br>
    <input type="email" name="email" placeholder="Email"><br><br>
    <input type="text" name="mobile_no" placeholder="Mobile"><br><br>
    <input type="text" name="country" placeholder="Country"><br><br>
    <input type="text" name="state" placeholder="State"><br><br>

    <label>Skills:</label><br>
    <input type="checkbox" name="skills[]" value="PHP"> PHP
    <input type="checkbox" name="skills[]" value="Laravel"> Laravel
    <input type="checkbox" name="skills[]" value="React"> React
    <br><br>

    <input type="password" name="password" placeholder="Password"><br><br>

    <button type="submit">Register</button>
</form>

<script>
document.getElementById('sellerForm').addEventListener('submit', function(e) {
    e.preventDefault();

    let formData = new FormData(this);

    fetch("{{ url('/api/seller/register') }}", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.status){
            alert(data.message);
             window.location.href = "/sellers-List";
        }else{
            console.log(data.errors);
            alert("Validation Error");
        }
    });
});
</script>

</body>
</html>
