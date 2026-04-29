package com.sintya.service;

import com.sintya.config.JwtUtil;
import com.sintya.entity.User;
import com.sintya.repository.UserRepository;
import org.springframework.security.crypto.bcrypt.BCryptPasswordEncoder;
import org.springframework.stereotype.Service;

import java.util.HashMap;
import java.util.Map;

@Service
public class UserService {

    private final UserRepository userRepo;
    private final JwtUtil jwtUtil;
    private final BCryptPasswordEncoder passwordEncoder =
            new BCryptPasswordEncoder();

    public UserService(UserRepository userRepo, JwtUtil jwtUtil) {
        this.userRepo = userRepo;
        this.jwtUtil = jwtUtil;
    }

    // ================= REGISTER USER =================
    public Map<String, Object> register(User user) {

        if (userRepo.findByEmail(user.getEmail()).isPresent()) {
            throw new RuntimeException("Email already registered");
        }

        user.setPassword(passwordEncoder.encode(user.getPassword()));
        user.setRole("USER");

        userRepo.save(user);

        String token = jwtUtil.generateToken(user.getEmail());

        Map<String, Object> res = new HashMap<>();
        res.put("message", "Register user success");
        res.put("token", token);

        return res;
    }

    // ================= REGISTER ADMIN =================
    public Map<String, Object> registerAdmin(User user) {

        if (userRepo.findByEmail(user.getEmail()).isPresent()) {
            throw new RuntimeException("Email already registered");
        }

        user.setPassword(passwordEncoder.encode(user.getPassword()));
        user.setRole("ADMIN");

        userRepo.save(user);

        String token = jwtUtil.generateToken(user.getEmail());

        Map<String, Object> res = new HashMap<>();
        res.put("message", "Register admin success");
        res.put("token", token);

        return res;
    }

    // ================= LOGIN (USER & ADMIN) =================
    public Map<String, Object> login(String email, String password) {

        User user = userRepo.findByEmail(email)
                .orElseThrow(() -> new RuntimeException("User not found"));

        if (!passwordEncoder.matches(password, user.getPassword())) {
            throw new RuntimeException("Wrong password");
        }

        String token = jwtUtil.generateToken(user.getEmail());

        Map<String, Object> res = new HashMap<>();
        res.put("message", "Login success");
        res.put("token", token);
        res.put("role", user.getRole());

        return res;
    }
}
