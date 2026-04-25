package servlets;

import dao.ItemDAO;
import jakarta.servlet.ServletException;
import jakarta.servlet.annotation.MultipartConfig;
import jakarta.servlet.annotation.WebServlet;
import jakarta.servlet.http.HttpServlet;
import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpServletResponse;
import jakarta.servlet.http.Part;
import models.Item;
import java.io.BufferedReader;
import java.io.IOException;
import java.io.InputStreamReader;
import java.math.BigDecimal;
import java.sql.SQLException;
import java.util.ArrayList;
import java.util.List;

@WebServlet("/import/csv")
@MultipartConfig
public class ImportServlet extends HttpServlet {
    private final ItemDAO itemDAO = new ItemDAO();

    @Override
    protected void doPost(HttpServletRequest request, HttpServletResponse response) throws ServletException, IOException {
        int collectionId = Integer.parseInt(request.getParameter("collectionId"));
        Part filePart = request.getPart("file");

        List<Item> itemsToImport = new ArrayList<>();

        try (BufferedReader reader = new BufferedReader(new InputStreamReader(filePart.getInputStream()))) {
            String line;
            boolean isHeader = true;

            while ((line = reader.readLine()) != null) {
                if (isHeader) {
                    isHeader = false;
                    continue;
                }

                String[] data = line.split(",(?=(?:[^\"]*\"[^\"]*\")*[^\"]*$)");
                if (data.length >= 7) {
                    itemsToImport.add(Item.builder()
                            .collectionId(collectionId)
                            .itemName(clean(data[0]))
                            .itemCategory(clean(data[1]))
                            .marketValue(new BigDecimal(clean(data[2])))
                            .originCountry(clean(data[3]))
                            .usagePeriod(clean(data[4]))
                            .itemHistory(clean(data[5]))
                            .hasOriginalLabel(Boolean.parseBoolean(clean(data[6])))
                            .build());
                }
            }

            itemDAO.importBatch(itemsToImport);
            response.sendRedirect(request.getContextPath() + "/items?collectionId=" + collectionId + "&import=success");

        } catch (SQLException e) {
            throw new ServletException(e);
        }
    }

    private String clean(String value) {
        if (value == null) return "";
        return value.trim().replaceAll("^\"|\"$", "").replace("\"\"", "\"");
    }
}