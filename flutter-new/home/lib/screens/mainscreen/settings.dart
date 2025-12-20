import 'package:flutter/material.dart';
import 'package:home/screens/login/Login.dart';
import 'package:home/screens/mainscreen/maps.dart';
import 'package:home/screens/sidescreens/mycards.dart';
import 'package:home/screens/sidescreens/myorders.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:home/screens/sidescreens/editprofile.dart';

class SettingsScreen extends StatefulWidget {
  const SettingsScreen({super.key});

  @override
  _SettingsScreenState createState() => _SettingsScreenState();
}

class _SettingsScreenState extends State<SettingsScreen> {
  Map<String, String> userData = {
    'fullName': 'Not set',
    'email': 'Not set',
    'address': 'Not set',
  };
  bool isLoading = true;

  @override
  void initState() {
    super.initState();
    userdata();
  }

  Future<void> userdata() async {
    final prefs = await SharedPreferences.getInstance();
    setState(() {
      userData['fullName'] = prefs.getString('fullName') ?? 'Not set';
      userData['email'] = prefs.getString('email') ?? 'Not set';
      userData['address'] = prefs.getString('address') ?? 'Not set';
      isLoading = false;
    });
  }

  @override
  Widget build(BuildContext context) {
    return SafeArea(
      child: SingleChildScrollView(
        child: Padding(
          padding: const EdgeInsets.all(20.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  IconButton(
                    onPressed: () {
                      Navigator.of(context).pop();
                    },
                    icon: const Icon(Icons.arrow_back_ios, size: 0),
                    padding: EdgeInsets.zero,
                    constraints: const BoxConstraints(),
                  ),
                  const Text(
                    'Settings',
                    style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                  ),
                  const SizedBox(width: 50),
                ],
              ),
              const SizedBox(height: 30),
              Center(
                child: Column(
                  children: [
                    Container(
                      padding: const EdgeInsets.all(5),
                      decoration: BoxDecoration(
                        color: Colors.orange.withOpacity(0.1),
                        shape: BoxShape.circle,
                      ),
                      child: CircleAvatar(
                        radius: 50,
                        backgroundColor: Colors.amber[700],
                        child: const Text('👤', style: TextStyle(fontSize: 40)),
                      ),
                    ),
                    const SizedBox(height: 15),
                    Text(
                      userData['fullName'] ?? 'Not set',
                      style: const TextStyle(
                        fontSize: 20,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    const SizedBox(height: 5),
                    Text(
                      userData['email'] ?? 'Not set',
                      style: const TextStyle(color: Colors.grey, fontSize: 14),
                    ),
                    const SizedBox(height: 15),
                    ElevatedButton(
                      onPressed: () async {
                        await Navigator.push(
                          context,
                          MaterialPageRoute(
                            builder: (context) => const Profileedit(),
                          ),
                        );
                        await userdata();
                      },
                      style: ElevatedButton.styleFrom(
                        backgroundColor: Colors.orange,
                        padding: const EdgeInsets.symmetric(
                          horizontal: 20,
                          vertical: 10,
                        ),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(20),
                        ),
                      ),
                      child: const Text(
                        'Edit Profile',
                        style: TextStyle(
                          fontWeight: FontWeight.bold,
                          color: Color.fromARGB(255, 255, 255, 255),
                        ),
                      ),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 30),
              settingitem(
                icon: Icons.location_on_outlined,
                title: 'Delivery Address',
                subtitle: 'Manage your delivery locations',
                onTap: () {
                  Navigator.push(
                    context,
                    MaterialPageRoute(
                      builder: (context) => const LocationScreen(),
                    ),
                  );
                },
              ),
              settingitem(
                icon: Icons.payment_outlined,
                title: 'My Cards',
                subtitle: 'Manage your cards',
                onTap: () {
                  Navigator.push(
                    context,
                    MaterialPageRoute(
                      builder: (context) => const MyCardsPage(),
                    ),
                  );
                },
              ),
              settingitem(
                icon: Icons.info_outline,
                title: 'My orders',
                subtitle: 'Check your orders',
                onTap: () {
                  Navigator.push(
                    context,
                    MaterialPageRoute(builder: (context) => const MyOrders()),
                  );
                },
              ),
              settingitem(
                icon: Icons.info_outline,
                title: 'About Us',
                subtitle: 'Learn more about our app',
                onTap: () {},
              ),
              settingitem(
                icon: Icons.logout,
                title: 'Log Out',
                subtitle: 'Sign out from your account',
                iconColor: Colors.red,
                titleColor: Colors.red,
                onTap: () {
                  Navigator.push(
                    context,
                    MaterialPageRoute(builder: (context) => const Login()),
                  );
                },
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget settingitem({
    required IconData icon,
    required String title,
    required String subtitle,
    Color iconColor = Colors.orange,
    Color titleColor = Colors.black,
    bool hasToggle = false,
    VoidCallback? onTap,
  }) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        margin: const EdgeInsets.only(bottom: 15),
        child: Row(
          children: [
            Container(
              padding: const EdgeInsets.all(10),
              decoration: BoxDecoration(
                color: iconColor.withOpacity(0.1),
                borderRadius: BorderRadius.circular(10),
              ),
              child: Icon(icon, color: iconColor, size: 22),
            ),
            const SizedBox(width: 15),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    title,
                    style: TextStyle(
                      fontWeight: FontWeight.bold,
                      fontSize: 16,
                      color: titleColor,
                    ),
                  ),
                  Text(
                    subtitle,
                    style: const TextStyle(color: Colors.grey, fontSize: 14),
                  ),
                ],
              ),
            ),
            if (hasToggle)
              Switch(
                value: true,
                onChanged: (value) {},
                activeColor: Colors.orange,
              )
            else
              const Icon(Icons.arrow_forward_ios, size: 16, color: Colors.grey),
          ],
        ),
      ),
    );
  }
}
