import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';
import 'package:shared_preferences/shared_preferences.dart';
import 'signup.dart';
import 'Forgotpassword.dart';
import 'Infopage.dart';
import 'package:home/delivery/deliverwelcome.dart';

class Login extends StatefulWidget {
  const Login({super.key});

  @override
  State<Login> createState() => _LoginState();
}

class _LoginState extends State<Login> {
  final TextEditingController email = TextEditingController();
  final TextEditingController pass = TextEditingController();
  bool isLoading = false;
  String errorMessage = '';
  String emailError = '';
  String passwordError = '';

  Future<void> loginUser() async {
    
    setState(() {
      isLoading = true;
      errorMessage = '';
      emailError = '';
      passwordError = '';
    });

    if (email.text.trim().isEmpty) {
      setState(() {
        emailError = 'Email is required';
        isLoading = false;
      });
      return;
    }

    if (!RegExp(
      r'^[\w-\.]+@([\w-]+\.)+[\w-]{2,4}$',
    ).hasMatch(email.text.trim())) {
      setState(() {
        emailError = 'Please enter a valid email address';
        isLoading = false;
      });
      return;
    }

    if (pass.text.isEmpty) {
      setState(() {
        passwordError = 'Password is required';
        isLoading = false;
      });
      return;
    }

    try {
      final url = 'http://192.168.1.5/php/login.php';
      final response = await http.post(
        Uri.parse(url),
        headers: {'Content-Type': 'application/json'},
        body: json.encode({'email': email.text.trim(), 'password': pass.text}),
      );
      if (response.body.trim().startsWith('{')) {
        final responseData = json.decode(response.body);

        if (responseData['success'] == true) {
          final int userID =
              responseData['userID'] is String
                  ? int.parse(responseData['userID'])
                  : responseData['userID'];
          final prefs = await SharedPreferences.getInstance();
          await prefs.setInt('userID', userID);
          
          final String role = responseData['role']?.toString() ?? 'client';

          if (role == 'delivery_guy') {
            Navigator.pushReplacement(
              context,
              MaterialPageRoute(builder: (context) => const OfflineScreen()),
            );
          } else {
            Navigator.pushReplacement(
              context,
              MaterialPageRoute(builder: (context) => const Infopage()),
            );
          }
        } else {
          if (responseData['message']?.toString().toLowerCase().contains(
                'email',
              ) ??
              false) {
            setState(() {
              emailError = 'Email not found';
            });
          } else if (responseData['message']?.toString().toLowerCase().contains(
                'password',
              ) ??
              false) {
            setState(() {
              passwordError = 'Incorrect password';
            });
          } else {
            setState(() {
              errorMessage =
                  responseData['message'] ?? 'Login failed. Please try again.';
            });
          }
        }
      } else {
        setState(() {
          errorMessage =
              'Server returned an invalid response. Please check server logs.';
        });
      }
    } catch (e) {
      print('Login error: $e');
      setState(() {
        errorMessage = 'Connection error. Please try again later.';
      });
    } finally {
      setState(() {
        isLoading = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    final ButtonStyle elevatedButtonStyle = ElevatedButton.styleFrom(
      padding: const EdgeInsets.symmetric(vertical: 15),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(30)),
      minimumSize: const Size(double.infinity, 50),
    );

    return Scaffold(
      resizeToAvoidBottomInset: false,
      body: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 20),
        child: Column(
          children: [
            const SizedBox(height: 60),
            const Center(
              child: Column(
                children: [
                  Text(
                    'Login',
                    style: TextStyle(
                      fontSize: 32,
                      fontWeight: FontWeight.bold,
                      color: Colors.black,
                    ),
                  ),
                  SizedBox(height: 10),
                  Text(
                    'Welcome again',
                    style: TextStyle(fontSize: 16, color: Colors.grey),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 40),
          
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  
                  const Text(
                    'Your Email',
                    style: TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.bold,
                      color: Colors.black,
                    ),
                  ),
                  const SizedBox(height: 10),
                  TextField(
                    controller: email,
                    keyboardType: TextInputType.emailAddress,
                    decoration: InputDecoration(
                      hintText: 'Enter your email',
                      border: OutlineInputBorder(
                        borderRadius: BorderRadius.circular(10),
                      ),
                      errorText: emailError.isNotEmpty ? emailError : null,
                    ),
                  ),
                  const SizedBox(height: 20),
                  
                  const Text(
                    'Password',
                    style: TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.bold,
                      color: Colors.black,
                    ),
                  ),
                  const SizedBox(height: 10),
                  TextField(
                    controller: pass,
                    obscureText: true,
                    decoration: InputDecoration(
                      hintText: 'Enter your password',
                      border: OutlineInputBorder(
                        borderRadius: BorderRadius.circular(10),
                      ),
                      errorText:
                          passwordError.isNotEmpty ? passwordError : null,
                    ),
                  ),
                  const SizedBox(height: 10),
                  if (errorMessage.isNotEmpty)
                    Container(
                      width: double.infinity,
                      padding: const EdgeInsets.all(8),
                      margin: const EdgeInsets.only(bottom: 10),
                      decoration: BoxDecoration(
                        color: Colors.red.withOpacity(0.1),
                        borderRadius: BorderRadius.circular(8),
                        border: Border.all(color: Colors.red.shade200),
                      ),
                      child: Text(
                        errorMessage,
                        style: const TextStyle(color: Colors.red, fontSize: 14),
                      ),
                    ),

                  const SizedBox(height: 10),
                  ElevatedButton(
                    onPressed: loginUser,
                    style: elevatedButtonStyle.copyWith(
                      backgroundColor: WidgetStateProperty.all(
                        const Color.fromARGB(231, 255, 72, 0), 
                      ),
                    ),
                    child:
                        isLoading
                            ? const CircularProgressIndicator(
                              color: Colors.white,
                            )
                            : const Text(
                              'Login',
                              style: TextStyle(
                                fontSize: 18,
                                color: Colors.white,
                              ),
                            ),
                  ),
                  const SizedBox(height: 10),
                  
                  TextButton(
                    onPressed: () {
                      Navigator.push(
                        context,
                        MaterialPageRoute(
                          builder: (context) => Forgotpassword(),
                        ),
                      );
                    },
                    child: const Text(
                      'Forgot your password?',
                      style: TextStyle(
                        fontSize: 16,
                        color: Color.fromARGB(231, 255, 72, 0), 
                      ),
                    ),
                  ),
                  const SizedBox(height: 20),
                
                  const Center(
                    child: Text(
                      'or Login With',
                      style: TextStyle(fontSize: 16, color: Colors.grey),
                    ),
                  ),
                  const SizedBox(height: 20),
                  
                  ElevatedButton(
                    onPressed: () {
                      
                    },
                    style: elevatedButtonStyle.copyWith(
                      backgroundColor: WidgetStateProperty.all(
                        const Color.fromARGB(255, 59, 89, 152), 
                      ),
                    ),
                    child: const Text(
                      'Login with Facebook',
                      style: TextStyle(fontSize: 18, color: Colors.white),
                    ),
                  ),
                  const SizedBox(height: 10),
                  
                  ElevatedButton(
                    onPressed: () {
                      
                    },
                    style: elevatedButtonStyle.copyWith(
                      backgroundColor: WidgetStateProperty.all(
                        const Color.fromARGB(255, 253, 55, 55), 
                      ),
                      side: WidgetStateProperty.all(
                        const BorderSide(color: Colors.grey), 
                      ),
                    ),
                    child: const Text(
                      'Login with Google',
                      style: TextStyle(fontSize: 18, color: Colors.white),
                    ),
                  ),
                  const Spacer(), 
                  
                  Center(
                    child: TextButton(
                      onPressed: () {
                        Navigator.push(
                          context,
                          MaterialPageRoute(
                            builder: (context) => const SignUp(),
                          ),
                        );
                      },
                      child: const Text(
                        'Don\'t have an Account? Sign Up',
                        style: TextStyle(
                          fontSize: 16,
                          color: Color.fromARGB(
                            231,
                            255,
                            72,
                            0,
                          ), 
                        ),
                      ),
                    ),
                  ),
                  const SizedBox(height: 20), 
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}
