<!DOCTYPE html>
<html>
<head>
    <title>Cálculo de Juros Simples</title>
</head>
<body>
    <form action="exer6.php" method="post">
        <label for="capital">Capital investido (R$):</label>
        <input type="number" id="capital" name="capital" step="0.01" required><br>
        
        <label for="taxa">Taxa de juro (% ao mês):</label>
        <input type="number" id="taxa" name="taxa" step="0.01" required><br>
        
        <label for="tempo">Tempo (meses):</label>
        <input type="number" id="tempo" name="tempo" required><br>
        
        <input type="submit" value="Calcular Juros">
    </form>
</body>
</html>