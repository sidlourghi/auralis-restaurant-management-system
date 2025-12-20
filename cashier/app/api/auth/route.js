// app/api/auth/route.js
import { NextResponse } from 'next/server';
import { query } from '../../../lib/db';
import bcrypt from 'bcryptjs';

export async function POST(request) {
  try {
    const body = await request.json();
    const { email, password } = body;
    if (!email || !password) {
      return NextResponse.json(
        { error: "Email and password are required" },
        { status: 400 }
      );
    }
    const users = await query(
      `SELECT u.userID, u.email, u.password, u.role, e.emploName as name 
       FROM user u 
       LEFT JOIN employee e ON u.userID = e.userID 
       WHERE u.email = ?`,
      [email]
    );

    if (users.length === 0) {
      return NextResponse.json(
        { error: "Invalid email or password" },
        { status: 401 }
      );
    }

    const user = users[0];
    const isPasswordValid = await bcrypt.compare(password, user.password);

    if (!isPasswordValid) {
      return NextResponse.json(
        { error: "Invalid email or password" },
        { status: 401 }
      );
    }
    const userData = {
      id: user.userID,
      email: user.email,
      role: user.role,
      name: user.name || "User",
    };

    return NextResponse.json({ success: true, user: userData });
  } catch (error) {
    console.error("Login error:", error);
    return NextResponse.json(
      { error: "Internal server error" },
      { status: 500 }
    );
  }
}