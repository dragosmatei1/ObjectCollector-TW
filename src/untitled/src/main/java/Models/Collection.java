package models;

import lombok.*;
import java.time.LocalDateTime;

@Data
@NoArgsConstructor
@AllArgsConstructor
@Builder
public class Collection {
    private int collectionId;
    private int userId;
    private String collectionName;
    private String collectionDescription;
    private boolean isShared;
    private LocalDateTime creationDate;
}