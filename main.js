function user() {
    var name = document.getElementById("name").value;
    var password = document.getElementById("password").value;

    if(name.length < 3){
        alert("user_name is 3 ");
        return false
    }
    
    if(password.length < 6){
        alert("user_name is 6 ");
        return false
    }
    return true;

}