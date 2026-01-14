#include <stdio.h>
#include <stdlib.h>
#include <string.h>
#include <ctype.h>

int main(void)
{
  char s[120];
  scanf("%s", s);
  if (!isupper(s[0])) {
	puts("No");return 0;
  }
  for (int i = 1;i < strlen(s); i++) {
	if (!islower(s[i])) {
		puts("No");return 0;
	}
  }
  puts("Yes");
  return 0;
}
