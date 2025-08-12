const express = require('express');
const fs = require('fs');
const app = express();
app.use(express.json());

app.post('/order', (req,res)=>{
    const { product, name, phone } = req.body;
    fs.appendFileSync('orders.txt', `Product: ${product}, Name: ${name}, Phone: ${phone}\n`);
    res.json({status:'success'});
});

app.listen(3000, ()=> console.log('Server running on port 3000'));
