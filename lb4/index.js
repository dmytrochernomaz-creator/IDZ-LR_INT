var express = require("express");
var app = express();
var http = require('http').Server(app);
var io = require('socket.io')(http);

app.use(express.static('public'));

app.get('/', function(req, res) {
  res.sendFile(__dirname + '/index.html');
});

io.on('connection', function(socket){
  console.log('користувач підключився');
  
  socket.on('send message', function(msg) {
    io.emit('receive message', msg);
  });
  
  socket.on('disconnect', function(){
    console.log('користувач відключився');
  });
});

http.listen(3000, function() {
  console.log('сервер запущено на порту *:3000');
});