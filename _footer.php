<?php
?>
    </div> <footer>
        <div class="container">
            <p>&copy; <?= date("Y") ?> Online Computer Store. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
<?php 
if (isset($conn)) {
    $conn->close(); 
}
?>