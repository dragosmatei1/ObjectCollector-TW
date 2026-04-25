package dao;

import models.User;
import util.DBConnection;
import util.PasswordHasher;
import java.sql.*;

public class UserDAO {
    public boolean register(User user) throws SQLException {
        String sql = "INSERT INTO users (username, emailAddress, passwordHash) VALUES (?, ?, ?)";
        try (Connection conn = DBConnection.getConnection();
             PreparedStatement ps = conn.prepareStatement(sql)) {
            ps.setString(1, user.getUsername());
            ps.setString(2, user.getEmailAddress());
            ps.setString(3, PasswordHasher.hash(user.getPasswordHash()));
            return ps.executeUpdate() > 0;
        }
    }

    public User login(String username, String password) throws SQLException {
        String sql = "SELECT * FROM users WHERE username = ? AND passwordHash = ?";
        try (Connection conn = DBConnection.getConnection();
             PreparedStatement ps = conn.prepareStatement(sql)) {
            ps.setString(1, username);
            ps.setString(2, PasswordHasher.hash(password));
            try (ResultSet rs = ps.executeQuery()) {
                if (rs.next()) {
                    return User.builder()
                            .userId(rs.getInt("userId"))
                            .username(rs.getString("username"))
                            .emailAddress(rs.getString("emailAddress"))
                            .build();
                }
            }
        }
        return null;
    }
}