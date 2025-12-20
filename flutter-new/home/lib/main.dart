import 'package:flutter/material.dart';
import 'package:home/screens/login/splash.dart';
import 'package:home/screens/mainscreen/carte.dart';
import 'package:provider/provider.dart';

void main() {
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return ChangeNotifierProvider(
      create: (context) => CartModel(),
      child: MaterialApp(
        title: 'Food Delivery App',
        theme: ThemeData(primarySwatch: Colors.orange),
        home: const Splash(),
      ),
    );
  }
}
