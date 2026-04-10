<style>
body {
    margin: 0;
    font-family: Arial;
    background: #f4f6f9;
}

.container {
    display: flex;
}

.sidebar {
    width: 220px;
    height: 100vh;
    background: #2c3e50;
    color: white;
    padding: 20px;
}

.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    margin: 10px 0;
    padding: 8px;
    border-radius: 5px;
}

.sidebar a:hover {
    background: #34495e;
}

.content {
    flex: 1;
    padding: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

th, td {
    padding: 10px;
    text-align: center;
}

th {
    background: #3498db;
    color: white;
}

tr:nth-child(even) {
    background: #f2f2f2;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 8px;
}
.right-sidebar {
    position: fixed;
    top: 0;
    right: -350px;
    width: 300px;
    height: 100vh;
    background: white;
    padding: 20px;
    box-shadow: -2px 0 10px rgba(0,0,0,0.2);
    transition: 0.3s;
    z-index: 1001;
}

.right-sidebar.active {
    right: 0;
}

.overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.4);
    display: none;
    z-index: 1000;
}

.overlay.active {
    display: block;
}
</style>
<script>
function openSidebar() {
    document.getElementById("rightSidebar").classList.add("active");
    document.getElementById("overlay").classList.add("active");
}

function closeSidebar() {
    document.getElementById("rightSidebar").classList.remove("active");
    document.getElementById("overlay").classList.remove("active");
}
</script>