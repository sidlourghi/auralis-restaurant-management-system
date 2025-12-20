import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:home/screens/mainscreen/home.dart';
import 'package:home/screens/sidescreens/tables.dart';
import 'package:intl/intl.dart';
import 'package:email_validator/email_validator.dart';
import 'package:shared_preferences/shared_preferences.dart';

class ReservationPage extends StatefulWidget {
  final int? tableNumber;

  const ReservationPage({super.key, this.tableNumber});

  @override
  State<ReservationPage> createState() => _ReservationPageState();
}

class _ReservationPageState extends State<ReservationPage>
    with SingleTickerProviderStateMixin {
  late TabController tab;
  final emailkey = GlobalKey<FormState>();
  final phonekey = GlobalKey<FormState>();
  final name = TextEditingController();
  final email = TextEditingController();
  final table = TextEditingController();
  final guestemail = TextEditingController();
  final date = TextEditingController();
  final time = TextEditingController();
  final request = TextEditingController();

  DateTime? datedonne;
  TimeOfDay? dateajouter;
  bool valider = false;

  int? userID;

  final Color primaryColor = const Color.fromARGB(255, 255, 119, 34);
  final Color secondaryColor = const Color(0xFFFBE9E7);
  final Color accentColor = const Color.fromARGB(240, 230, 124, 25);

  @override
  void initState() {
    super.initState();
    tab = TabController(length: 2, vsync: this);
    if (widget.tableNumber != null) {
      table.text = widget.tableNumber.toString();
    }
    usserID();
  }

  Future<void> usserID() async {
    final prefs = await SharedPreferences.getInstance();
    setState(() {
      userID = prefs.getInt('userID');
    });
  }

  @override
  void dispose() {
    tab.dispose();
    name.dispose();
    email.dispose();
    table.dispose();
    guestemail.dispose();
    date.dispose();
    time.dispose();
    request.dispose();
    super.dispose();
  }

  Future<void> navigateToTableSelection(
    TextEditingController controller,
  ) async {
    final selectedTable = await Navigator.push(
      context,
      MaterialPageRoute(
        builder:
            (context) =>
                TableSelectionScreen(currentSelection: controller.text),
      ),
    );

    if (selectedTable != null && selectedTable is String) {
      setState(() {
        controller.text = selectedTable;
      });
    }
  }

  Widget tableSelectionField({
    required TextEditingController controller,
    required String label,
    required IconData icon,
    required Function() onTap,
    String? Function(String?)? validator,
  }) {
    return Container(
      decoration: BoxDecoration(
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.05),
            blurRadius: 8,
            offset: const Offset(0, 3),
          ),
        ],
      ),
      child: TextFormField(
        controller: controller,
        decoration: InputDecoration(
          labelText: label,
          prefixIcon: Icon(icon, color: primaryColor),
          suffixIcon: Icon(
            Icons.arrow_forward_ios,
            color: primaryColor,
            size: 18,
          ),
          border: OutlineInputBorder(
            borderRadius: BorderRadius.circular(12),
            borderSide: BorderSide.none,
          ),
          filled: true,
          fillColor: Colors.white,
          contentPadding: const EdgeInsets.symmetric(horizontal: 16),
          floatingLabelBehavior: FloatingLabelBehavior.auto,
          errorStyle: TextStyle(
            color: const Color.fromARGB(255, 211, 102, 47),
            fontWeight: FontWeight.w500,
          ),
        ),
        style: TextStyle(fontSize: 16, color: Colors.grey.shade800),
        readOnly: true,
        onTap: onTap,
        validator: validator,
      ),
    );
  }

  Future<void> datechoix(
    BuildContext context,
    TextEditingController controller,
  ) async {
    final DateTime? picked = await showDatePicker(
      context: context,
      initialDate: datedonne ?? DateTime.now(),
      firstDate: DateTime.now(),
      lastDate: DateTime.now().add(const Duration(days: 60)),
      builder: (context, child) {
        return Theme(
          data: Theme.of(context).copyWith(
            colorScheme: ColorScheme.light(
              primary: primaryColor,
              onPrimary: Colors.white,
              onSurface: Colors.black,
            ),
          ),
          child: child!,
        );
      },
    );

    if (picked != null) {
      setState(() {
        datedonne = picked;
        controller.text = DateFormat('EEE, MMM d, yyyy').format(picked);
      });
    }
  }

  Future<void> temp(
    BuildContext context,
    TextEditingController controller,
  ) async {
    final TimeOfDay? picked = await showTimePicker(
      context: context,
      initialTime: dateajouter ?? TimeOfDay.now(),
      builder: (context, child) {
        return Theme(
          data: Theme.of(context).copyWith(
            colorScheme: ColorScheme.light(
              primary: primaryColor,
              onPrimary: Colors.white,
              onSurface: Colors.black,
            ),
          ),
          child: child!,
        );
      },
    );

    if (picked != null) {
      setState(() {
        dateajouter = picked;
        controller.text = picked.format(context);
      });
    }
  }

  Future<void> valideremail() async {
    if (emailkey.currentState!.validate()) {
      setState(() {
        valider = true;
      });

      try {
        final reservationData = {
          'name': name.text,
          'email': email.text,
          'date': date.text,
          'time': time.text,
          'number': int.parse(guestemail.text),
          'request': request.text,
          'tableNumber': int.parse(table.text),
        };

        final response = await http.post(
          Uri.parse('http://192.168.1.5/php/reservation.php'),
          headers: {'Content-Type': 'application/json'},
          body: jsonEncode(reservationData),
        );

        if (response.statusCode == 200) {
          final responseData = jsonDecode(response.body);
          if (responseData['success'] == true) {
            ScaffoldMessenger.of(context).showSnackBar(
              SnackBar(
                content: Text(responseData['message']),
                backgroundColor: Colors.green,
              ),
            );
            name.clear();
            email.clear();
            table.clear();
            guestemail.clear();
            date.clear();
            time.clear();
            request.clear();

            Navigator.pushAndRemoveUntil(
              context,
              MaterialPageRoute(builder: (context) => const Home()),
              (route) => false,
            );
          } else {
            ScaffoldMessenger.of(context).showSnackBar(
              SnackBar(
                content: Text(responseData['message'] ?? 'Unknown error'),
                backgroundColor: Colors.red,
              ),
            );
          }
        } else {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text('Server error: ${response.statusCode}'),
              backgroundColor: Colors.red,
            ),
          );
        }
      } catch (e) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Error: ${e.toString()}'),
            backgroundColor: Colors.red,
          ),
        );
      } finally {
        if (mounted) {
          setState(() {
            valider = false;
          });
        }
      }
    }
  }

  Future<void> validerphone() async {
    if (phonekey.currentState!.validate()) {
      setState(() {
        valider = true;
      });
      try {
        await Future.delayed(const Duration(seconds: 2));
        if (!mounted) return;
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Row(
              children: [
                Icon(Icons.check_circle, color: Colors.white),
                SizedBox(width: 12),
                Expanded(
                  child: Text(
                    'Your reservation has been sent. We will call you later to confirme',
                    style: TextStyle(fontSize: 16),
                  ),
                ),
              ],
            ),
            backgroundColor: Colors.green.shade600,
            behavior: SnackBarBehavior.floating,
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(10),
            ),
            margin: EdgeInsets.all(12),
            padding: EdgeInsets.symmetric(vertical: 12, horizontal: 16),
            duration: Duration(seconds: 4),
          ),
        );
      } catch (e) {
        if (!mounted) return;
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Row(
              children: [
                Icon(Icons.error, color: Colors.white),
                SizedBox(width: 12),
                Expanded(
                  child: Text(
                    'Error: ${e.toString()}',
                    style: TextStyle(fontSize: 16),
                  ),
                ),
              ],
            ),
            backgroundColor: const Color.fromARGB(255, 211, 121, 47),
            behavior: SnackBarBehavior.floating,
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(10),
            ),
            margin: EdgeInsets.all(12),
            padding: EdgeInsets.symmetric(vertical: 12, horizontal: 16),
          ),
        );
      } finally {
        if (mounted) {
          setState(() {
            valider = false;
          });
        }
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text(
          'Table Reservation',
          style: TextStyle(
            fontWeight: FontWeight.bold,
            fontSize: 22,
            letterSpacing: 0.5,
          ),
        ),
        backgroundColor: primaryColor,
        foregroundColor: Colors.white,
        centerTitle: true,
        elevation: 0,
        shape: const RoundedRectangleBorder(
          borderRadius: BorderRadius.vertical(bottom: Radius.circular(16)),
        ),
        leading: IconButton(
          icon: const Icon(Icons.arrow_back_ios_new, color: Colors.white),
          onPressed: () {
            Navigator.push(
              context,
              MaterialPageRoute(builder: (context) => const Home()),
            );
          },
        ),
        bottom: TabBar(
          controller: tab,
          indicatorColor: Colors.white,
          indicatorWeight: 3,
          labelColor: Colors.white,
          unselectedLabelColor: Colors.white.withOpacity(0.7),
          labelStyle: const TextStyle(
            fontWeight: FontWeight.bold,
            fontSize: 15,
          ),
          tabs: const [
            Tab(
              text: 'Email Reservation',
              icon: Icon(Icons.email_outlined),
              iconMargin: EdgeInsets.only(bottom: 4),
            ),
            Tab(
              text: 'Phone Reservation',
              icon: Icon(Icons.phone_outlined),
              iconMargin: EdgeInsets.only(bottom: 4),
            ),
          ],
        ),
      ),
      body: Container(
        decoration: BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topCenter,
            end: Alignment.bottomCenter,
            colors: [Colors.white, secondaryColor.withOpacity(0.3)],
          ),
        ),
        child: TabBarView(
          controller: tab,
          children: [emailformule(), phoneformule()],
        ),
      ),
    );
  }

  Widget emailformule() {
    return SingleChildScrollView(
      physics: const BouncingScrollPhysics(),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Form(
          key: emailkey,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              header(
                'Reservation by Email',
                'Please complete all required fields',
              ),
              const SizedBox(height: 24),
              input(
                controller: name,
                label: 'Full Name',
                icon: Icons.person_outline,
                validator: (value) {
                  if (value == null || value.trim().isEmpty) {
                    return 'Please enter your name';
                  }
                  return null;
                },
              ),
              const SizedBox(height: 16),
              input(
                controller: email,
                label: 'Email Address',
                icon: Icons.email_outlined,
                keyboardType: TextInputType.emailAddress,
                validator: (value) {
                  if (value == null || value.trim().isEmpty) {
                    return 'Please enter your email';
                  }
                  if (!EmailValidator.validate(value.trim())) {
                    return 'Please enter a valid email';
                  }
                  return null;
                },
              ),
              const SizedBox(height: 16),
              tableSelectionField(
                controller: table,
                label: 'Table Selection',
                icon: Icons.table_bar,
                onTap: () => navigateToTableSelection(table),
                validator: (value) {
                  if (value == null || value.trim().isEmpty) {
                    return 'Please select a table';
                  }
                  return null;
                },
              ),
              const SizedBox(height: 16),
              input(
                controller: guestemail,
                label: 'Number of Guests',
                icon: Icons.group_outlined,
                keyboardType: TextInputType.number,
                inputFormatters: [FilteringTextInputFormatter.digitsOnly],
                validator: (value) {
                  if (value == null || value.trim().isEmpty) {
                    return 'Please enter number of guests';
                  }
                  final guests = int.tryParse(value.trim());
                  if (guests == null || guests < 1) {
                    return 'Please enter a valid number';
                  }
                  if (guests > 12) {
                    return 'more then 12? call us directly';
                  }
                  return null;
                },
              ),
              const SizedBox(height: 16),
              input(
                controller: date,
                label: 'Reservation Date',
                icon: Icons.calendar_today_outlined,
                readOnly: true,
                onTap: () => datechoix(context, date),
                validator: (value) {
                  if (value == null || value.trim().isEmpty) {
                    return 'Please select a date';
                  }
                  return null;
                },
              ),
              const SizedBox(height: 16),
              input(
                controller: time,
                label: 'Reservation Time',
                icon: Icons.access_time_outlined,
                readOnly: true,
                onTap: () => temp(context, time),
                validator: (value) {
                  if (value == null || value.trim().isEmpty) {
                    return 'Please select a time';
                  }
                  return null;
                },
              ),
              const SizedBox(height: 16),
              input(
                controller: request,
                label: 'Special Requests (Optional)',
                icon: Icons.note_outlined,
                maxLines: 3,
              ),
              const SizedBox(height: 24),
              submit('Reserve Table', valider, valideremail),
              const SizedBox(height: 24),
              rules(),
            ],
          ),
        ),
      ),
    );
  }

  Widget phoneformule() {
    return SingleChildScrollView(
      physics: const BouncingScrollPhysics(),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Form(
          key: phonekey,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              header(
                'Reservation by Phone',
                'Please complete all required fields',
              ),
              const SizedBox(height: 24),
              submit('Reserve Table', valider, validerphone),
              const SizedBox(height: 24),
            ],
          ),
        ),
      ),
    );
  }

  Widget header(String title, String subtitle) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          title,
          style: TextStyle(
            fontSize: 24,
            fontWeight: FontWeight.bold,
            color: primaryColor,
          ),
        ),
        const SizedBox(height: 8),
        Text(
          subtitle,
          style: TextStyle(fontSize: 16, color: Colors.grey.shade700),
        ),
      ],
    );
  }

  Widget input({
    required TextEditingController controller,
    required String label,
    required IconData icon,
    int maxLines = 1,
    bool readOnly = false,
    TextInputType? keyboardType,
    List<TextInputFormatter>? inputFormatters,
    Function()? onTap,
    String? Function(String?)? validator,
  }) {
    return Container(
      decoration: BoxDecoration(
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.05),
            blurRadius: 8,
            offset: const Offset(0, 3),
          ),
        ],
      ),
      child: TextFormField(
        controller: controller,
        decoration: InputDecoration(
          labelText: label,
          prefixIcon: Icon(icon, color: primaryColor),
          border: OutlineInputBorder(
            borderRadius: BorderRadius.circular(12),
            borderSide: BorderSide.none,
          ),
          filled: true,
          fillColor: Colors.white,
          contentPadding: EdgeInsets.symmetric(
            vertical: maxLines > 1 ? 20 : 0,
            horizontal: 16,
          ),
          floatingLabelBehavior: FloatingLabelBehavior.auto,
          errorStyle: TextStyle(
            color: const Color.fromARGB(255, 211, 102, 47),
            fontWeight: FontWeight.w500,
          ),
        ),
        style: TextStyle(fontSize: 16, color: Colors.grey.shade800),
        maxLines: maxLines,
        readOnly: readOnly,
        keyboardType: keyboardType,
        inputFormatters: inputFormatters,
        onTap: onTap,
        validator: validator,
      ),
    );
  }

  Widget submit(String text, bool isLoading, Function() onPressed) {
    return Container(
      width: double.infinity,
      height: 56,
      decoration: BoxDecoration(
        boxShadow: [
          BoxShadow(
            color: primaryColor.withOpacity(0.3),
            blurRadius: 12,
            offset: const Offset(0, 5),
          ),
        ],
        borderRadius: BorderRadius.circular(12),
        gradient: LinearGradient(
          colors: [primaryColor, accentColor],
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
        ),
      ),
      child: ElevatedButton(
        onPressed: isLoading ? null : onPressed,
        style: ElevatedButton.styleFrom(
          backgroundColor: Colors.transparent,
          foregroundColor: Colors.white,
          shadowColor: Colors.transparent,
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(12),
          ),
          padding: const EdgeInsets.symmetric(vertical: 14),
        ),
        child:
            isLoading
                ? SizedBox(
                  width: 24,
                  height: 24,
                  child: CircularProgressIndicator(
                    color: Colors.white,
                    strokeWidth: 3,
                  ),
                )
                : Row(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    const Icon(Icons.check_circle_outline, size: 24),
                    const SizedBox(width: 12),
                    Text(
                      text,
                      style: const TextStyle(
                        fontSize: 18,
                        fontWeight: FontWeight.bold,
                        letterSpacing: 0.5,
                      ),
                    ),
                  ],
                ),
      ),
    );
  }

  Widget rules() {
    return Card(
      elevation: 4,
      shadowColor: Colors.black26,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
      child: Container(
        decoration: BoxDecoration(
          borderRadius: BorderRadius.circular(16),
          gradient: LinearGradient(
            colors: [Colors.white, secondaryColor.withOpacity(0.4)],
            begin: Alignment.topLeft,
            end: Alignment.bottomRight,
          ),
        ),
        child: Padding(
          padding: const EdgeInsets.all(20.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  Icon(Icons.info_outline, color: primaryColor, size: 24),
                  const SizedBox(width: 12),
                  Text(
                    'Reservation Policies',
                    style: TextStyle(
                      fontWeight: FontWeight.bold,
                      fontSize: 18,
                      color: primaryColor,
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 16),
              rules2('Reservations are subject to availability'),
              rules2('Hold reservations for 15 max'),
              rules2(
                'For cancellations, please notify us at least 2 hours in advance',
              ),
              rules2('more than 12 people?,call directly'),
            ],
          ),
        ),
      ),
    );
  }

  Widget rules2(String text) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 10),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Icon(Icons.check_circle, color: primaryColor, size: 18),
          const SizedBox(width: 12),
          Expanded(
            child: Text(
              text,
              style: TextStyle(
                fontSize: 15,
                height: 1.4,
                color: Colors.grey.shade800,
              ),
            ),
          ),
        ],
      ),
    );
  }
}
