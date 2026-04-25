package models;

import lombok.*;
import java.time.LocalDateTime;

@Data
@NoArgsConstructor
@AllArgsConstructor
@Builder
public class User {
    private int userId;
    private String username;
    private String emailAddress;
    private String passwordHash;
    private LocalDateTime registrationDate;
}