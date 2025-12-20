import 'package:flutter/material.dart';
import 'infosr.dart';

class Splash extends StatefulWidget {
  const Splash({super.key});

  @override
  _SplashState createState() => _SplashState();
}

class _SplashState extends State<Splash> with SingleTickerProviderStateMixin {
  late AnimationController animationer;
  late Animation<double> movinganimation;
  late Animation<double> scaleanimation;

  @override
  void initState() {
    super.initState();

    animationer = AnimationController(
      vsync: this,
      duration: const Duration(seconds: 2),
    );

    movinganimation = Tween<double>(
      begin: 0.0,
      end: 1.0,
    ).animate(CurvedAnimation(parent: animationer, curve: Curves.easeInOut));

    scaleanimation = Tween<double>(
      begin: 0.8,
      end: 1.0,
    ).animate(CurvedAnimation(parent: animationer, curve: Curves.elasticOut));

    animationer.forward();

    Future.delayed(const Duration(seconds: 4), () {
      Navigator.pushReplacement(
        context,
        MaterialPageRoute(builder: (context) => const Infosr()),
      );
    });
  }

  @override
  void dispose() {
    animationer.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.white,
      body: Center(
        child: AnimatedBuilder(
          animation: animationer,
          builder: (context, child) {
            return Opacity(
              opacity: movinganimation.value,
              child: Transform.scale(
                scale: scaleanimation.value,
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    const Text(
                      'SnackDash',
                      style: TextStyle(
                        fontSize: 56,
                        fontWeight: FontWeight.bold,
                        color: Color.fromARGB(255, 0, 0, 0),
                        letterSpacing: 1.5,
                        shadows: [
                          Shadow(
                            blurRadius: 10,
                            color: Colors.black12,
                            offset: Offset(3, 3),
                          ),
                        ],
                      ),
                    ),
                    const SizedBox(height: 40),
                    Container(
                      width: 80,
                      height: 80,
                      margin: const EdgeInsets.only(top: 20),
                      child: const CircularProgressIndicator(
                        valueColor: AlwaysStoppedAnimation<Color>(
                          Color.fromARGB(255, 0, 0, 0),
                        ),
                        strokeWidth: 8,
                      ),
                    ),
                  ],
                ),
              ),
            );
          },
        ),
      ),
    );
  }
}
